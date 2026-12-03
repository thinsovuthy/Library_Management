<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Request $r)
    {
        $members = Member::query()
            ->when($r->q, fn ($q) => $q->where(fn ($w) =>
                $w->where('name', 'like', "%{$r->q}%")
                  ->orWhere('code', 'like', "%{$r->q}%")))
            ->orderBy('code')
            ->paginate(10)
            ->withQueryString();

        $total = Member::count();

        return view('members.index', compact('members', 'total'));
    }
}