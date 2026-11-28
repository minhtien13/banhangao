<?php

namespace App\Http\Controllers;

use App\Http\Services\contact\contactService;
use Illuminate\Http\Request;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Session;

class ContactController extends Controller
{
    protected $contactService;

    public function __construct(contactService $contactService)
    {
        $this->contactService = $contactService;
    }

    public function index()
    {
        return view('blogs.contact', [
            'title' => 'trang liên hệ - SHOPBASIC',
            'staturs' => 1,
            'data' => $this->contactService->show()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'content' => 'required'
        ], [
            'name.required' => 'Vui lòng nhập họ và tên của bạn',
            'email.required' => 'Vui lòng nhập địa chỉ email',
            'email.email' => 'Địa chỉ email không đúng định dạng',
            'content.required' => 'Vui lòng nhập nội dung liên hệ'
        ]);

        ContactMessage::create([
            'name' => (string) $request->input('name'),
            'email' => (string) $request->input('email'),
            'phone' => (string) $request->input('phone'),
            'content' => (string) $request->input('content')
        ]);

        Session::flash('success', 'Gửi liên hệ thành công. Chúng tôi sẽ liên hệ lại với bạn sớm nhất!');

        return redirect()->back();
    }
}
