<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Branch;

class BranchController extends Controller
{
    //
    public function branch_mgmt()
    {
        $branches = Branch::all();
        return view('branch-mgmt.branch-mgmt', compact('branches'));
    }

    public function store_branch(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // Store branch
        $branch = new Branch();
        $branch->name = $request->name;


        $branch->save();

        return redirect()->back()->with('success', 'Branch added successfully!');
    }

    public function edit_branch($id)
    {
        $branch = Branch::findOrFail($id);
        return view('branch-mgmt.edit-branch', compact('branch'));
    }

    public function update_branch(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $branch = Branch::findOrFail($id);

        $branch->name = $request->name;

        $branch->save();

        return redirect()->route('branch-mgmt.branch-mgmt')->with('success', 'Branch updated successfully.');
    }


    public function delete_branch($id)
    {
        $branch = Branch::findOrFail($id);

        $branch->delete();

        return redirect()->route('branch-mgmt.branch-mgmt')->with('success', 'Branch deleted successfully.');
    }
}
