<?php

namespace App\Http\Controllers;

use App\Http\Requests\SerpRequest;
use App\Services\SerpService;

class SerpController extends Controller
{
    private SerpService $serpService;
    public function __construct(SerpService $serpService)
    {
        $this->serpService = $serpService;
    }
    public function index()
    {
        return view('serp.index');
    }
    public function store(SerpRequest $request) {
        return view('serp.index',['response' => $this->serpService->search($request->validated()), 'request' => $request->validated()]);
    }
}
