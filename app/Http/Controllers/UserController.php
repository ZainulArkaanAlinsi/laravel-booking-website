<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\HotelBooking;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // Admin: these routes are already behind the "admin" middleware.

    public function index()
    {
        return view('dashboard.user.index', ['users' => User::with('Customer')->where('is_admin', 0)->latest('id')->paginate(20)]);
    }

    public function create()
    {
        return view('dashboard.user.form', ['user' => null]);
    }

    public function edit(User $user)
    {
        return view('dashboard.user.form', compact('user'));
    }

    public function post(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'max:255'],
            'username' => ['required', 'min:3', 'max:255', 'unique:users'],
            'email' => ['required', 'email', 'max:255', 'unique:users'],
            'telp' => ['nullable', 'regex:/^\+?[0-9 \-]{6,20}$/'],
            'password' => ['required', 'min:8', 'max:255'],
        ]);

        User::create([
            'c_id' => Customer::create(['name' => $data['name']])->id,
            'username' => $data['username'],
            'email' => $data['email'],
            'telp' => $data['telp'] ?? null,
            'password' => bcrypt($data['password']),
            'is_admin' => 0,
        ]);

        return redirect('/dashboard/user')->with('success', 'Pengguna dibuat.');
    }

    public function update(Request $request)
    {
        $this->saveIdentity($request, User::findOrFail($request->id));

        return redirect('/dashboard/user')->with('success', 'Pengguna diperbarui.');
    }

    public function delete($id)
    {
        User::where('is_admin', 0)->findOrFail($id)->delete();

        return back()->with('success', 'Pengguna dihapus.');
    }

    // The signed-in guest.

    public function profile()
    {
        if (Auth::guest()) {
            return redirect('/login');
        }

        return view('user.profile', ['user' => Auth::user()]);
    }

    public function updatefront(Request $request, $id)
    {
        if (Auth::guest()) {
            return redirect('/login');
        }
        abort_unless(Auth::id() == $id, 404);
        $user = Auth::user();

        if ($request->newpassword) {
            $request->validate(['newpassword' => ['min:8', 'max:255']]);
            if ($request->confirmation !== $request->newpassword) {
                return redirect('/myaccount')->with('error', 'Password tidak sama.');
            }
            $user->update(['password' => bcrypt($request->newpassword)]);
        } else {
            $this->saveIdentity($request, $user);
        }

        return redirect('/myaccount')->with('success', 'Perubahan disimpan.');
    }

    public function cusedit()
    {
        if (Auth::guest()) {
            return redirect('/login');
        }

        return view('user.edit', ['user' => Auth::user()]);
    }

    public function cusfoto(Request $request)
    {
        if (Auth::guest()) {
            return redirect('/login');
        }
        // Always the signed-in account, and checked before anything is stored.
        abort_unless(Auth::id() == $request->id, 404);
        $request->validate(['image' => 'required|image|file|max:5120']); // the form says 5 MB

        Auth::user()->update(['image' => $request->file('image')->store('user-images', 'public')]);

        return back()->with('success', 'Foto diperbarui.');
    }

    public function delfoto($id)
    {
        if (Auth::guest()) {
            return redirect('/login');
        }
        abort_unless(Auth::id() == $id, 404);
        $user = Auth::user();
        if ($user->image) {
            Storage::disk('public')->delete($user->image);
            $user->update(['image' => null]);
        }

        return back()->with('success', 'Foto dihapus.');
    }

    public function history()
    {
        if (Auth::guest()) {
            return redirect('/login');
        }

        return view('user.history', [
            'bookings' => HotelBooking::where('user_id', Auth::id())->latest('id')->paginate(10),
        ]);
    }

    /** Only the fields a booking needs are collected. */
    private function saveIdentity(Request $request, User $user): void
    {
        $data = $request->validate([
            'name' => 'sometimes|required|max:255',
            'username' => ['required', 'min:3', 'max:255', Rule::unique('users')->ignore($user->id)],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'telp' => ['nullable', 'regex:/^\+?[0-9 \-]{6,20}$/'],
        ]);

        if (isset($data['name'])) {
            $user->Customer->update(['name' => $data['name']]);
        }
        $user->update(collect($data)->only('username', 'email', 'telp')->all());
    }
}
