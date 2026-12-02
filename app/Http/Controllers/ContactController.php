<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function store(ContactRequest $request): RedirectResponse
    {
        Message::create($request->validated());

        return to_route('contact')->with('status', 'Your message was sent successfully.');
    }

    public function index(): View
    {
        $messages = Message::query()->orderByDesc('created_at')->orderByDesc('id')->get();

        return view('admin.messages.index', compact('messages'));
    }
}
