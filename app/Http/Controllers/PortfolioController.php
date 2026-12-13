<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        return view('home', ['p' => config('portfolio')]);
    }

    public function contact(Request $request): RedirectResponse
    {
        // Honeypot: bots fill the hidden "website" field, humans don't.
        if (filled($request->input('website'))) {
            return redirect(route('home').'#contact')->with('sent', true);
        }

        $services = array_column(config('portfolio.services'), 'title');
        $services[] = 'Something else';

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'service' => ['nullable', Rule::in($services)],
            'budget' => ['nullable', Rule::in(config('portfolio.budgets'))],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        $msg = ContactMessage::create($data + ['ip' => $request->ip()]);

        // Email notification. Configure MAIL_* in .env; with the default "log"
        // mailer the email is written to storage/logs instead of being sent.
        try {
            Mail::raw(
                "New enquiry from your portfolio\n\n"
                ."Name: {$msg->name}\nEmail: {$msg->email}\n"
                ."Service: ".($msg->service ?: '-')."\nBudget: ".($msg->budget ?: '-')."\n\n"
                .$msg->message,
                fn ($m) => $m->to(config('portfolio.email'))
                    ->replyTo($msg->email, $msg->name)
                    ->subject('Portfolio enquiry: '.$msg->name)
            );
        } catch (\Throwable $e) {
            Log::warning('Contact email failed: '.$e->getMessage());
        }

        return redirect(route('home').'#contact')->with('sent', true);
    }
}
