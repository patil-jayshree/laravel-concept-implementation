<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Ai\Agents\SupportBot;

class AiController extends Controller
{
    public function ask() {
        $response = $response = (new SupportBot)
            ->forUser(auth()->user())
            ->prompt("How do queues work?");

        return response()->json(["answer" => (string) $response]);
    }
}
