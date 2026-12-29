<?php

namespace App\Http\Middleware;

use App\Models\Teacher;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTeacherLoggedIn
{
    public function handle(Request $request, Closure $next): Response
    {
        $teacherId = $request->session()->get('teacher_id');
        if (! $teacherId) {
            return redirect()->route('login');
        }

        $teacher = Teacher::find($teacherId);
        if (! $teacher) {
            $request->session()->forget('teacher_id');
            return redirect()->route('login');
        }

        $request->attributes->set('teacher', $teacher);
        view()->share('activeTeacher', $teacher);

        return $next($request);
    }
}
