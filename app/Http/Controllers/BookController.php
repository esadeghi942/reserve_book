<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index($status = null)
    {
        if ($status == null) {
            $books = Book::all();
        } else
            $books = Book::where('status', $status)->get();
        return Response()->json($books);
    }

    public function show($barcode)
    {
        $book=Book::where('barcode', $barcode)->with('reserves')->first();
        return Response()->json($book);
    }
}
