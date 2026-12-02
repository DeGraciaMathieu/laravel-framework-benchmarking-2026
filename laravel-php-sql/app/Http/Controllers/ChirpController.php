<?php

namespace App\Http\Controllers;

use App\Data\Chirp;
use App\Data\ChirpRepository;
use App\Data\Page;
use Illuminate\Http\Request;

class ChirpController extends Controller
{
    private const PER_PAGE = 50;

    public function __construct(private ChirpRepository $chirps) {}

    public function index(Request $request): Page
    {
        $page = $this->currentPage($request);
        $offset = ($page - 1) * self::PER_PAGE;

        return new Page(
            items: $this->chirps->latest(self::PER_PAGE, $offset),
            total: $this->chirps->count(),
            perPage: self::PER_PAGE,
            currentPage: $page,
            path: $request->url(),
        );
    }

    public function show(int $chirp): Chirp
    {
        return $this->chirps->find($chirp) ?? abort(404);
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
