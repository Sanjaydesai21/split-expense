<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Group;
use Illuminate\Support\Facades\DB;


class GroupController extends Controller
{

    public function index()
    {
        return view('home');
    }
    // View All Groups
    public function groups()
    {
        $groups = Group::getAllGroups();
        return view('groups.groups', compact('groups'));
    }

    public function create()
    {
        return view('groups.group_create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'group_name' => 'required|string|max:255',
        ]);


        Group::createGroup($request->group_name);

        return redirect('/groups')->with('success', 'Group created successfully!');
    }
    public function addMemberForm($id)
    {
        $group = Group::getGroupById($id);
        return view('groups.add-member', compact('group'));
    }

    public function storeMember(Request $request, $id)
    {
        $request->validate([
            'member_name' => 'required|string|max:255',
        ]);

        Group::addGroupMember($id, $request->member_name);

        return redirect('/groups/' . $id)->with('success', 'Member added successfully!');
    }
    public function view($id)
    {
        $group = Group::getGroupById($id);
        $members = Group::getGroupMembers($id);
        $expenses = Group::getGroupExpensesWithShares($id);

        return view('groups.view_member', compact('group', 'members', 'expenses'));
    }
    // Show form to add expense
    public function addExpenseForm($id)
    {
        $group = Group::getGroupById($id);
        $members = Group::getGroupMembers($id);
        return view('groups.add_expense', compact('group', 'members'));
    }

    // Store expense and shares
    public function storeExpense(Request $request, $id)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'paid_by' => 'required|numeric',
            'split_among' => 'required|array|min:1',
        ]);

        $expenseId = Group::addExpense($id, $request->title, $request->amount, $request->paid_by);

        $share = $request->amount / count($request->split_among);

        foreach ($request->split_among as $memberId) {
            Group::addExpenseShare($expenseId, $memberId, $share);
        }

        return redirect('/groups/' . $id)->with('success', 'Expense added and split successfully!');
    }
    public function settleUp($id)
    {
        $group = Group::getGroupById($id);
        $members = Group::getGroupMembers($id);

        // Step 1: Calculate total paid by each member
        $paidMap = [];
        $expenses = DB::table('expenses')->where('group_id', $id)->get();
        foreach ($expenses as $exp) {
            $paidMap[$exp->paid_by] = ($paidMap[$exp->paid_by] ?? 0) + $exp->amount;
        }

        // Step 2: Calculate total owed by each member (based on shares)
        $owedMap = [];
        $shares = DB::table('expense_shares')
            ->join('expenses', 'expense_shares.expense_id', '=', 'expenses.id')
            ->where('expenses.group_id', $id)
            ->select('expense_shares.member_id', 'expense_shares.share_amount')
            ->get();

        foreach ($shares as $share) {
            $owedMap[$share->member_id] = ($owedMap[$share->member_id] ?? 0) + $share->share_amount;
        }

        // Step 3: Calculate net balance for each member
        $balances = [];
        foreach ($members as $member) {
            $paid = $paidMap[$member->id] ?? 0;
            $owed = $owedMap[$member->id] ?? 0;
            $balances[] = [
                'id' => $member->id,
                'name' => $member->member_name,
                'paid' => $paid,
                'owed' => $owed,
                'net' => $paid - $owed,
            ];
        }

        // Step 4: Build who owes whom
        $creditors = [];
        $debtors = [];

        foreach ($balances as $b) {
            if ($b['net'] > 0) {
                $creditors[] = ['name' => $b['name'], 'amount' => $b['net']];
            } elseif ($b['net'] < 0) {
                $debtors[] = ['name' => $b['name'], 'amount' => -$b['net']];
            }
        }

        $settlements = [];
        while (!empty($debtors) && !empty($creditors)) {
            $debtor = array_shift($debtors);
            $creditor = array_shift($creditors);

            $amount = min($debtor['amount'], $creditor['amount']);

            $settlements[] = [
                'from' => $debtor['name'],
                'to' => $creditor['name'],
                'amount' => $amount,
            ];

            // Update remaining balances
            $debtor['amount'] -= $amount;
            $creditor['amount'] -= $amount;

            if ($debtor['amount'] > 0) array_unshift($debtors, $debtor);
            if ($creditor['amount'] > 0) array_unshift($creditors, $creditor);
        }

        return view('groups.settle-up', compact('group', 'balances', 'settlements'));
    }
}
