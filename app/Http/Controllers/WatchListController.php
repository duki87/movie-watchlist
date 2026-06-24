<?php

namespace App\Http\Controllers;

use App\DTO\AddWatchListItemDto;
use App\DTO\UpdateWatchListItemDto;
use App\Http\Requests\StoreWatchlistRequest;
use App\Http\Requests\UpdateWatchlistRequest;
use App\Http\Resources\WatchListItemResource;
use App\Models\WatchListItem;
use App\Services\WatchlistService;
use Exception;
use Illuminate\Http\Request;

class WatchListController extends Controller
{
    public function __construct(
        private WatchListService $watchlistService
    )
    {}

    public function index(Request $request)
    {
        $status = $request->query('status');
        $watchList = WatchListItem::where("user_id", auth()->id())->orderBy('created_at', 'desc');
        if($status) {
            $watchList = $watchList->where('status', $status);
        }
        return WatchListItemResource::collection($watchList->paginate(10));
    }

    public function store(StoreWatchlistRequest $request)
    {
        $watchListItem = $this->watchlistService->addItem(new AddWatchListItemDto($request->imdbId, auth()->user()));
        return response()->json(new WatchListItemResource($watchListItem),201);
    }

    public function show(WatchListItem $watchListItem)
    {
        if($watchListItem->user_id != auth()->id()) throw new Exception("The requested watchlist item was not found.");
        return new WatchListItemResource($watchListItem);
    }

    public function update(UpdateWatchlistRequest $request, WatchListItem $watchListItem)
    {
        if($watchListItem->user_id != auth()->id()) throw new Exception("The requested watchlist item was not found.");
        $watchListItem = $this->watchlistService->updateItem($watchListItem, UpdateWatchListItemDto::fromArray(
            $request->validated()
        ));
        return new WatchListItemResource($watchListItem);
    }

    public function destroy(WatchListItem $watchListItem)
    {
        $this->watchlistService->deleteItem($watchListItem);
        return response()->json(['message' => 'Deleted successfully'], 200);
    }
}
