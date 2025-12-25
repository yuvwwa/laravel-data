<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FormController extends Controller
{
    public function showForm()
    {
        return view('form');
    }

    public function submitForm(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|min:2',
            'email' => 'required|email',
            'message' => 'required|min:5',
        ]);

        $filename = 'form_' . uniqid() . '.json';

        Storage::disk('local')->put(
            'forms/' . $filename,
            json_encode($validated, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
        );

        return redirect()->back()->with('success', 'Данные успешно сохранены');
    }

    public function showData()
    {
        $files = Storage::disk('local')->files('forms');
        $data = [];

        foreach ($files as $file) {
            $content = Storage::disk('local')->get($file);
            $data[] = json_decode($content, true);
        }

        return view('data', compact('data'));
    }
}
