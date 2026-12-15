<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Models\Post;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Ensure default admin exists if users table is empty
        if (User::count() === 0) {
            User::create([
                'name' => 'Deep Rana',
                'email' => config('portfolio.contact.email', 'deeprana2150@gmail.com'),
                'password' => Hash::make('Deep@2026'),
            ]);
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['email' => 'Invalid credentials.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    public function dashboard()
    {
        return view('admin.dashboard', [
            'inquiries' => Inquiry::latest()->get(),
            'projects' => Project::latest()->get(),
            'posts' => Post::latest()->get(),
        ]);
    }

    public function storeProject(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'industry' => ['required', 'string', 'max:100'],
            'summary' => ['required', 'string', 'max:1000'],
            'modules' => ['required', 'string'],
            'stack' => ['required', 'string'],
        ]);

        Project::create([
            'title' => $data['title'],
            'industry' => $data['industry'],
            'summary' => $data['summary'],
            'modules' => array_values(array_filter(array_map('trim', explode(',', $data['modules'])))),
            'stack' => array_values(array_filter(array_map('trim', explode(',', $data['stack'])))),
            'is_featured' => true,
        ]);

        return back()->with('status', 'Project added!');
    }

    public function updateProject(Request $request, Project $project)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'industry' => ['required', 'string', 'max:100'],
            'summary' => ['required', 'string', 'max:1000'],
            'modules' => ['required', 'string'],
            'stack' => ['required', 'string'],
        ]);

        $project->update([
            'title' => $data['title'],
            'industry' => $data['industry'],
            'summary' => $data['summary'],
            'modules' => array_values(array_filter(array_map('trim', explode(',', $data['modules'])))),
            'stack' => array_values(array_filter(array_map('trim', explode(',', $data['stack'])))),
        ]);

        return back()->with('status', 'Project updated!');
    }

    public function deleteProject(Project $project)
    {
        $project->delete();
        return back()->with('status', 'Project deleted.');
    }

    public function storePost(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'excerpt' => ['required', 'string', 'max:400'],
            'body' => ['required', 'string'],
        ]);

        $slug = Str::slug($data['title']);
        if (Post::where('slug', $slug)->exists()) {
            $slug .= '-' . time();
        }

        Post::create([
            'title' => $data['title'],
            'slug' => $slug,
            'excerpt' => $data['excerpt'],
            'body' => $data['body'],
            'published_at' => now(),
        ]);

        return back()->with('status', 'Blog post published!');
    }

    public function updatePost(Request $request, Post $post)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'excerpt' => ['required', 'string', 'max:400'],
            'body' => ['required', 'string'],
        ]);

        $post->update($data);

        return back()->with('status', 'Blog post updated!');
    }

    public function deletePost(Post $post)
    {
        $post->delete();
        return back()->with('status', 'Blog post deleted.');
    }

    public function deleteInquiry(Inquiry $inquiry)
    {
        $inquiry->delete();
        return back()->with('status', 'Inquiry deleted.');
    }
}
