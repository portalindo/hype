<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\Theme;

class ThemeController extends Controller
{
    /**
     * Change theme
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function changeTheme(Request $request)
    {
        $theme = $request->theme;
        Theme::setTheme($theme);
        
        return response()->json([
            'status' => 200,
            'message' => 'Theme changed successfully'
        ]);
    }
}
