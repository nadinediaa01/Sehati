<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\ProfileUpdateRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function csrf(Request $request): JsonResponse
    {
        return $this->success('CSRF token created.', [
            'token' => csrf_token(),
        ]);
    }

    public function register(RegisterRequest $request): JsonResponse
    {
        $data = $request->validated();
        $hasDisability = $data['has_disability'] === 'yes';

        $user = User::create([
            'name' => $data['full_name'],
            'national_id' => $data['national_id'],
            'email' => $data['national_id'].'@sehatna.local',
            'phone' => $data['phone'],
            'birth_date' => $data['birth_date'],
            'gender' => $data['gender'],
            'has_disability' => $hasDisability,
            'disability_type' => $hasDisability ? $data['disability_type'] : null,
            'shelter_center_name' => $data['shelter_center_name'],
            'detailed_address' => $data['detailed_address'],
            'password' => $data['password'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return $this->success('تم إنشاء الحساب بنجاح.', [
            'user' => $this->userPayload($user),
        ], 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $data = $request->validated();
        $credentials = [
            'national_id' => $data['national_id'],
            'password' => $data['password'],
        ];
        $remember = (bool) ($data['remember'] ?? false);

        if (! Auth::attempt($credentials, $remember)) {
            throw ValidationException::withMessages([
                'national_id' => ['رقم الهوية أو كلمة السر غير صحيحة.'],
            ]);
        }

        $request->session()->regenerate();

        return $this->success('تم تسجيل الدخول بنجاح.', [
            'user' => $this->userPayload($request->user()),
        ]);
    }

    public function redirectToGoogle()
    {
        $state = Str::random(40);
        session(['google_oauth_state' => $state]);

        $query = http_build_query([
            'client_id' => config('services.google.client_id'),
            'redirect_uri' => config('services.google.redirect_uri'),
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'access_type' => 'online',
            'prompt' => 'select_account',
        ]);

        return redirect('https://accounts.google.com/o/oauth2/v2/auth?'.$query);
    }

    public function handleGoogleCallback(Request $request)
    {
        if ($request->string('state')->toString() !== session('google_oauth_state')) {
            return redirect($this->frontendUrl('/?google_login=invalid_state'));
        }

        $tokenResponse = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'client_id' => config('services.google.client_id'),
            'client_secret' => config('services.google.client_secret'),
            'redirect_uri' => config('services.google.redirect_uri'),
            'grant_type' => 'authorization_code',
            'code' => $request->string('code')->toString(),
        ]);

        if (! $tokenResponse->successful()) {
            return redirect($this->frontendUrl('/?google_login=token_failed'));
        }

        $googleUserResponse = Http::withToken($tokenResponse->json('access_token'))
            ->get('https://www.googleapis.com/oauth2/v3/userinfo');

        if (! $googleUserResponse->successful()) {
            return redirect($this->frontendUrl('/?google_login=user_failed'));
        }

        $googleUser = $googleUserResponse->json();
        $email = $googleUser['email'] ?? null;
        $googleId = $googleUser['sub'] ?? null;

        if (! $email || ! $googleId) {
            return redirect($this->frontendUrl('/?google_login=missing_profile'));
        }

        $user = User::where('google_id', $googleId)
            ->orWhere('email', $email)
            ->first();

        if ($user) {
            $user->forceFill([
                'google_id' => $googleId,
                'email' => $email,
            ])->save();
        } else {
            $user = User::create([
                'google_id' => $googleId,
                'name' => $googleUser['name'] ?? 'Google User',
                'national_id' => 'google_'.$googleId,
                'email' => $email,
                'password' => Str::random(32),
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->forget('google_oauth_state');

        return redirect($this->frontendUrl('/?google_login=success'));
    }

    public function me(Request $request): JsonResponse
    {
        return $this->success('تم جلب بيانات المستخدم.', [
            'user' => $this->userPayload($request->user()),
        ]);
    }

    public function updateProfile(ProfileUpdateRequest $request): JsonResponse
    {
        $data = $request->validated();
        $hasDisability = $data['has_disability'] === 'yes';
        $user = $request->user();

        $user->update([
            'name' => $data['full_name'],
            'national_id' => $data['national_id'],
            'phone' => $data['phone'],
            'birth_date' => $data['birth_date'],
            'gender' => $data['gender'],
            'has_disability' => $hasDisability,
            'disability_type' => $hasDisability ? $data['disability_type'] : null,
            'shelter_center_name' => $data['shelter_center_name'],
            'detailed_address' => $data['detailed_address'],
        ]);

        return $this->success('تم تحديث الملف الشخصي بنجاح.', [
            'user' => $this->userPayload($user->refresh()),
        ]);
    }

    public function deleteProfileData(Request $request): JsonResponse
    {
        $user = $request->user();

        $user->update([
            'phone' => null,
            'birth_date' => null,
            'gender' => null,
            'has_disability' => false,
            'disability_type' => null,
            'shelter_center_name' => null,
            'detailed_address' => null,
        ]);

        return $this->success('تم حذف البيانات الشخصية القابلة للمسح بنجاح.', [
            'user' => $this->userPayload($user->refresh()),
        ]);
    }

    public function deleteAccount(Request $request): JsonResponse
    {
        $user = $request->user();

        Auth::guard('web')->logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return $this->success('تم حذف الحساب بنجاح.');
    }

    public function logout(Request $request): JsonResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return $this->success('تم تسجيل الخروج بنجاح.');
    }

    /**
     * @return array<string, mixed>
     */
    private function userPayload(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'national_id' => $user->national_id,
            'phone' => $user->phone,
            'birth_date' => $user->birth_date?->toDateString(),
            'gender' => $user->gender,
            'has_disability' => $user->has_disability,
            'disability_type' => $user->disability_type,
            'shelter_center_name' => $user->shelter_center_name,
            'detailed_address' => $user->detailed_address,
        ];
    }

    private function success(string $message, array $data = [], int $status = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $status);
    }

    private function frontendUrl(string $path): string
    {
        return rtrim((string) config('app.frontend_url', env('FRONTEND_URL', 'http://localhost:5174')), '/').$path;
    }
}
