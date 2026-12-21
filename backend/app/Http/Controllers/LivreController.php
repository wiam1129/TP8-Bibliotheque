<?php

namespace App\Http\Controllers;

use App\Models\Livre;
use App\Http\Requests\StoreLivreRequest;
use App\Http\Resources\LivreResource;

class LivreController extends Controller
{
    public function index()
    {
        return LivreResource::collection(Livre::all());
    }

    public function show(Livre $livre)
    {
        return new LivreResource($livre);
    }

    public function store(StoreLivreRequest $request)
    {
        $livre = Livre::create($request->validated());

        return (new LivreResource($livre))
            ->response()
            ->setStatusCode(201);
    }
}