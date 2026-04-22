<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
class FaceLoginController extends Controller
{
    public function login(Request $request)
    {
        try {
            $inputFace = json_decode($request->face_descriptor);

            $users = User::whereNotNull('face_descriptor')->get();

            foreach ($users as $user) {

                $savedFace = json_decode($user->face_descriptor);

                $distance = $this->faceDistance($savedFace, $inputFace);

                if ($distance < 0.5) {
                    Auth::login($user);
                    return response()->json([
                        'success' => true,
                        'message' => 'Login successful'
                    ]);
                }
            }

            return response()->json([
                'success' => false, 
                'message' => 'Face not recognized'
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    private function faceDistance($face1, $face2)
    {
        $sum = 0;
        for ($i = 0; $i < count($face1); $i++) {
            $sum += pow($face1[$i] - $face2[$i], 2);
        }

        return sqrt($sum);
    }

    public function fetchRegister(Request $request)
    {
        try {
            Auth::user()->update([
            'face_descriptor' => $request->face_descriptor
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Face descriptor updated successfully.'
        ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }
}
