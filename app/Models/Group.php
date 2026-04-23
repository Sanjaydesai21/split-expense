<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

class Group
{
    public static function getAllGroups()
    {
        return DB::table('groups')
            ->where('created_by', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public static function createGroup($name)
    {
        return DB::table('groups')->insert([
            'name' => $name,
            'created_by' => auth()->id(),
            'created_at' => now(),
        ]);
    }
    public static function getGroupById($id)
    {
        return DB::table('groups')->where('id', $id)->first();
    }

    public static function addGroupMember($groupId, $memberName)
    {
        return DB::table('group_members')->insert([
            'group_id' => $groupId,
            'member_name' => $memberName,
            'joined_at' => now(),
        ]);
    }
    public static function getGroupWithMembers($groupId)
    {
        $group = DB::table('groups')->where('id', $groupId)->first();
        $members = DB::table('group_members')->where('group_id', $groupId)->get();

        return [
            'group' => $group,
            'members' => $members
        ];
    }
    // Get members (for expense split form)
    public static function getGroupMembers($groupId)
    {
        return DB::table('group_members')->where('group_id', $groupId)->get();
    }

    // Add a new expense
    public static function addExpense($groupId, $title, $amount, $paidBy)
    {
        return DB::table('expenses')->insertGetId([
            'group_id' => $groupId,
            'title' => $title,
            'amount' => $amount,
            'paid_by' => $paidBy,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public static function addExpenseShare($expenseId, $memberId, $shareAmount)
    {
        return DB::table('expense_shares')->insert([
            'expense_id' => $expenseId,
            'member_id' => $memberId,
            'share_amount' => $shareAmount,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public static function getGroupExpensesWithShares($groupId)
    {
        $expenses = DB::table('expenses')
            ->where('group_id', $groupId)
            ->orderBy('created_at', 'desc')
            ->get();

        foreach ($expenses as $expense) {
            $payer = DB::table('group_members')->where('id', $expense->paid_by)->first();
            $expense->paid_by = $payer ? $payer->member_name : 'Unknown';

            $shares = DB::table('expense_shares')
                ->where('expense_id', $expense->id)
                ->join('group_members', 'expense_shares.member_id', '=', 'group_members.id')
                ->select('group_members.member_name', 'expense_shares.share_amount')
                ->get();

            $expense->shares = $shares;
        }

        return $expenses;
    }
}
