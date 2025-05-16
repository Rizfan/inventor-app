<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\Role;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class TrashController extends Controller
{
    use AuthorizesRequests;
    //
    public function index()
    {
        $this->authorize('Audit & Restore');
        // Get all the trashed items
        $items = Item::onlyTrashed()->get();
        $users = User::onlyTrashed()->get();
        $roles = Role::onlyTrashed()->get();
        $categories = Category::onlyTrashed()->get();
        $transactions = Transaction::onlyTrashed()->get();

        // Return the view with the trashed items
        return view('pages.trash.index', compact('items', 'users', 'roles', 'categories', 'transactions'));
    }
}
