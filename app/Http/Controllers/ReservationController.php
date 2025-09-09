<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReserveRequest;
use App\Http\Requests\ReturnRequest;
use App\Models\Book;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function reserve(ReserveRequest $request)
    {
        $book=Book::where('barcode',$request->barcode)->first();
        if($book->status != 'exists'){
            return response()->json(['message' => 'Book not available'], 409);        }

        $reserve=$book->reserves()->create([
            'date_reserve'=>now()->format('Y-m-d'),
            'user_id'=> $request->user_id,
            'date_estimate_return'=>now()->addDays(7)->format('Y-m-d'),
        ]);

        $book->changeReserve($reserve->id);
        return response()->json('Book reserved successfully', 201);
    }

    public function return(ReturnRequest $request)
    {
        $book=Book::where('barcode',$request->barcode)->first();
        if($book->status == 'exists'){
            return response()->json(['message' => 'Book Exists'], 409);
        }

        $book->last_reserve->update([
            'status'=>'return',
            'date_return'=>now()->format('Y-m-d'),
        ]);

        $book->changeExists();

        return response()->json('Book Returned successfully', 201);

    }

    public function renew(Request $request)
    {
        $book=Book::where('barcode',$request->barcode)->first();

        if($book->status == 'exists'){
            return response()->json(['message' => 'Book Exists'], 403);
        }
        $last_reserve=$book->last_reserve;

        $last_reserve->update([
            'date_estimate_return'=>now()->addDays(7)->format('Y-m-d'),
        ]);

        return response()->json('Book Renew successfully', 201);
    }
}
