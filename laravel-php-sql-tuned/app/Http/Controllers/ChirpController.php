<?php

namespace App\Http\Controllers;

use App\Data\ChirpRepository;
use App\Data\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChirpController extends Controller
{
    private const PER_PAGE = 50;

    private const PATH = '/api/v1/chirps';

    public function __construct(private ChirpRepository $chirps) {}

    public function index(Request $request): JsonResponse
    {
        $page = $this->currentPage($request);
        $offset = ($page - 1) * self::PER_PAGE;
        [$items, $total] = $this->chirps->latest(self::PER_PAGE, $offset);

        return new JsonResponse(new Page(
            items: $items,
            total: $total,
            perPage: self::PER_PAGE,
            currentPage: $page,
            // Same absolute URL as $request->url(), without its query string parsing.
            path: $request->getSchemeAndHttpHost().self::PATH,
        ));
    }

    public function show(int $chirp): JsonResponse
    {
        return new JsonResponse($this->chirps->find($chirp) ?? abort(404));
    }

    /**
     * Same rule as Laravel's paginator: anything but a positive integer is page 1.
     */
    private function currentPage(Request $request): int
    {
        $page = filter_var($request->query('page'), FILTER_VALIDATE_INT);

        return $page !== false && $page >= 1 ? $page : 1;
    }
}
