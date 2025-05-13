<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Item;
use App\Models\Role;
use App\Models\Transaction;
use App\Models\User;

class DashboardController extends Controller
{
    //
    public function index()
    {
        // Get all the trashed items
        $items = Item::all();
        $users = User::all();
        $roles = Role::all();
        $categories = Category::all();
        $transactions = Transaction::all();

        // Return the view with the trashed items
        return view('pages.dashboard', compact('items', 'users', 'roles', 'categories', 'transactions'));
    }
}
