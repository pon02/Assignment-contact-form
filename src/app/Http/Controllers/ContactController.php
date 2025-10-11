<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Http\Requests\ContactRequest;
use App\Models\Category;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ContactExport;

class ContactController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('contacts.index', compact('categories'));
    }

    public function confirm(ContactRequest $request)
    {
        // dd($request->method());
        $tel = $request->tel1 . $request->tel2 . $request->tel3;
        $contact = $request->only([
            'category_id', 'first_name', 'last_name', 'gender', 'email', 'address', 'building', 'detail'
        ]);
        $contact['tel'] = $tel;

        $category = Category::find($contact['category_id']);
        $contact['category_name'] = $category ? $category->content : '-';

        return view('contacts.confirm', compact('contact'));
    }

    public function back(Request $request)
    {
        $request->flash();
        return redirect()->route('contacts.index');
    }

    public function store(Request $request)
    {
        // 隠しフィールドから値を取得
        $contact = $request->only([
            'category_id', 'first_name', 'last_name', 'gender', 'email', 'address', 'building', 'detail', 'tel'
        ]);

        Contact::create($contact);

        return view('contacts.thanks');
    }

    public function indexAdmin()
    {
        $contacts = Contact::with('category')->paginate(7);
        $categories = Category::all();

        return view('admin.index', compact('contacts', 'categories'));
    }

    public function destroy(Request $request)
    {
        Contact::destroy($request->id);
        return redirect('/admin');
    }

    public function search(Request $request)
    {
        $contacts = Contact::with('category')
            ->CategorySearch($request->category_id)
            ->GenderSearch($request->gender)
            ->DateSearch($request->date)
            ->KeywordSearch($request->keyword)
            ->paginate(7);

        $categories = Category::all();

        return view('admin.index', compact('contacts', 'categories'));
    }

    public function show($id)
    {
        $contact = Contact::with('category')->findOrFail($id);
        return view('admin.show', compact('contact'));
    }

    public function export(Request $request) {
        $query = Contact::with('category')
            ->CategorySearch($request->category_id)
            ->GenderSearch($request->gender)
            ->DateSearch($request->date)
            ->KeywordSearch($request->keyword);

        $contacts = $query->get();

        return Excel::download(new ContactExport($contacts), 'contacts.csv');
    }
}
