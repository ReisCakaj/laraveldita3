<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index() {
    $students = [
        [
        "emri" => "Arianit",
        "mosha" => 32,
        "foto" => "https://www.pngall.com/wp-content/uploads/5/Profile-PNG-High-Quality-Image.png"
    ],
    [
        "emri" => "Ardian",
        "mosha" => 30,
        "foto" => "https://www.pngall.com/wp-content/uploads/5/Profile-PNG-High-Quality-Image.png"
    ],
    [
        "emri" => "Ardian",
        "mosha" => 30,
        "foto" => "https://www.pngall.com/wp-content/uploads/5/Profile-PNG-High-Quality-Image.png"
    ],
    ];

    return view('students', compact('students'));
}
public function show($id) {
   return "Studenti me id: " . $id;
}
public function about(){
    return "Kjo eshte faqja e about";
}

}  
