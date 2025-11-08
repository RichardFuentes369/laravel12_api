<?php

namespace App\Http\Controllers;


abstract class Controller
{

    public function consultaPaginada($model, $request){

        $model = "App\Models\\".$model;

        $consulta = $model::query();
        $consulta->orderBy($request->sortBy, $request->sortOrder);
        $items = $consulta->paginate($request->perPage, ['*'], 'page', $request->currentPage);
        $nextPageUrl = $items->nextPageUrl();
        $prevPageUrl = $items->previousPageUrl();
        $extractPageNumber = function (?string $url): ?int {
            if (!$url) {
                return null;
            }
            $urlComponents = parse_url($url);

            if (!isset($urlComponents['query'])) {
                return null;
            }

            parse_str($urlComponents['query'], $queryParams);

            return isset($queryParams['page']) && is_numeric($queryParams['page'])
                ? (int) $queryParams['page']
                : null;
        };
        $nextPageNumber = $extractPageNumber($nextPageUrl);
        $prevPageNumber = $extractPageNumber($prevPageUrl);

        $respuesta = [
            'model' => $model,
            'message' => 'Items encontrados.',
            'data' => $items->items(),
            'pagination' => [
                'total' => $items->total(),
                'per_page' => $items->perPage(),
                'current_page' => $items->currentPage(),
                'last_page' => $items->lastPage(),
                'from' => $items->firstItem(),
                'to' => $items->lastItem(),
                'links' => [
                    'first_page_url' => 1,
                    'last_page_url' => $items->lastPage(),
                    'next_page_url' => $nextPageNumber,
                    'prev_page_url' => $prevPageNumber,
                ],
            ]
        ];

        return $respuesta;
    }

}
