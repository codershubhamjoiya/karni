<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (Auth::user()?->role !== 'admin') {
            abort(403, 'Only admins can view all users.');
        }

        $data = User::orderBy('id')->get();

        return view('index', [
            'data' => $data,
            'totalUsers' => $data->count(),
        ]);
    }


    /**
     * Show the form for creating a new resource.
     */
    
    public function create()
    {
        return view("registration");
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'confirm_email' => 'required|same:email',
            'phone' => 'required|numeric|digits:10|unique:users,phone',
            'confirm_phone' => 'required|same:phone',
            'password' => 'required|min:6',
            'confirm_password' => 'required|same:password',
            'role' => 'required|in:customer,seller,vendor',
        ], [
            'email.unique' => "This email is already registered",
            'phone.unique' => "This number is already registered",
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'role' => $request->role ?? 'customer',
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login');
    }
            

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        //
    }

    public function login(){
        return view('/login');
    }

    public function checkLogin(Request $request)
    {
        $payload = $request->validate([
            'phone' => 'required|numeric|digits:10',
        ]);

        $user = User::where('phone', $payload['phone'])->first();

        if (! $user) {
            return back()->withErrors([
                'phone' => 'No account found with this phone number. Please register first.',
            ])->withInput();
        }

        $otp = random_int(1000, 9999);
        $expiresAt = now()->addMinutes(10);

        session([
            'otp_login' => [
                'user_id' => $user->id,
                'phone' => $user->phone,
                'otp' => (string) $otp,
                'expires_at' => $expiresAt->timestamp,
            ],
        ]);

        $missingConfig = [];

        if (! config('services.twilio.sid')) {
            $missingConfig[] = 'TWILIO_ACCOUNT_SID';
        }
        if (! config('services.twilio.token')) {
            $missingConfig[] = 'TWILIO_AUTH_TOKEN';
        }
        if (! config('services.twilio.from')) {
            $missingConfig[] = 'TWILIO_FROM_NUMBER';
        }

        if (! empty($missingConfig)) {
            return back()->withErrors(['phone' => 'SMS provider is not configured. Please set ' . implode(', ', $missingConfig) . ' in .env.']);
        }

        $toPhone = $user->phone;
        if (preg_match('/^[0-9]{10}$/', $toPhone)) {
            $toPhone = '+91' . $toPhone;
        }

        try {
            $response = Http::withBasicAuth(config('services.twilio.sid'), config('services.twilio.token'))
                ->asForm()
                ->post("https://api.twilio.com/2010-04-01/Accounts/" . config('services.twilio.sid') . "/Messages.json", [
                    'From' => config('services.twilio.from'),
                    'To' => $toPhone,
                    'Body' => "Your Karni login OTP is: {$otp}. It is valid for 10 minutes.",
                ]);

            if (! $response->successful()) {
                Log::error('Twilio OTP failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                    'phone' => $toPhone,
                ]);

                return back()->withErrors(['phone' => 'Failed to send OTP. Please check your Twilio configuration and phone number.']);
            }
        } catch (\Throwable $e) {
            Log::error('Twilio OTP exception', ['message' => $e->getMessage(), 'phone' => $toPhone]);
            return back()->withErrors(['phone' => 'Failed to send OTP. Please check your Twilio configuration and phone number.']);
        }

        return redirect()->route('login.verify');
    }

    public function verifyForm()
    {
        if (! session('otp_login')) {
            return redirect()->route('login')->withErrors(['email' => 'Please enter your email and phone number first.']);
        }

        return view('login-verify');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:4',
        ]);

        $otpData = session('otp_login');

        if (! $otpData) {
            return redirect()->route('login')->withErrors(['email' => 'OTP session expired. Please request a new code.']);
        }

        if (now()->timestamp > $otpData['expires_at']) {
            session()->forget('otp_login');
            return redirect()->route('login')->withErrors(['email' => 'OTP has expired. Please request a new code.']);
        }

        if ($request->otp !== $otpData['otp']) {
            return back()->withErrors(['otp' => 'The OTP is invalid.'])->withInput();
        }

        $user = User::find($otpData['user_id']);
        if (! $user) {
            session()->forget('otp_login');
            return redirect()->route('login')->withErrors(['email' => 'User not found. Please try again.']);
        }

        Auth::login($user, true);
        $request->session()->regenerate();
        session()->forget('otp_login');

        if ($user->role === 'admin') {
            return redirect()->route('user.index');
        }

        if (in_array($user->role, ['seller', 'vendor'], true)) {
            return redirect()->route('vendor.dashboard');
        }

        return redirect()->route('customer.products');
    }

    private function generateUniquePhone(): string
    {
        do {
            $phone = (string) random_int(1000000000, 9999999999);
        } while (User::where('phone', $phone)->exists());

        return $phone;
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
