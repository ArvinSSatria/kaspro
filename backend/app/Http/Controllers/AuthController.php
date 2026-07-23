<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\AuditLog;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            if (!$user->is_active || ($user->company_id && !$user->company->is_active)) {
                Auth::logout();
                return response()->json(['success' => false, 'message' => 'Account or Company is inactive', 'errors' => null], 403);
            }
            
            $user->update([
                'last_login_at' => now(),
                'last_login_ip' => $request->ip()
            ]);

            $token = $user->createToken('auth_token')->plainTextToken;
            
            AuditLog::create([
                'company_id' => $user->company_id,
                'user_id' => $user->id,
                'action' => 'login',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Login successful',
                'data' => [
                    'access_token' => $token,
                    'user' => $user->load('company', 'roles.permissions')
                ],
                'meta' => null
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Invalid credentials', 'errors' => null], 401);
    }

    public function logout(Request $request)
    {
        $user = $request->user();
        AuditLog::create([
            'company_id' => $user->company_id,
            'user_id' => $user->id,
            'action' => 'logout',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent()
        ]);
        $user->currentAccessToken()->delete();
        
        return response()->json(['success' => true, 'message' => 'Logged out successfully', 'data' => null, 'meta' => null]);
    }

    public function me(Request $request)
    {
        return response()->json([
            'success' => true,
            'message' => 'User retrieved successfully',
            'data' => $request->user()->load('company', 'roles.permissions'),
            'meta' => null
        ]);
    }
}
