<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ShopRequest;
use App\Services\ShopService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    /**
     * @var ShopService
     */
    protected ShopService $shopService;

    /**
     * ShopController constructor.
     *
     * @param ShopService $shopService
     */
    public function __construct(ShopService $shopService)
    {
        $this->shopService = $shopService;
    }

    /**
     * Получить все товары
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getAll(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
        ]);

        [$store, $productTypes] = $this->shopService->getAllForClub(
            $request->club_id,
            $request->user()?->id ?? 0
        );

        // Преобразуем коллекцию в массив и добавляем поле icon, если оно отсутствует
        $products = $store->map(function ($item) {
            $item->icon = $item->icon ?? 'images/shop/placeholder.svg';
            return $item;
        })->toArray();

        return response()->json([
            'products' => $products,
            'productTypes' => $productTypes,
        ]);
    }

    /**
     * Найти товары
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function find(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
            'search' => 'required|string|max:500',
        ]);

        $products = $this->shopService->search($request->search, $request->club_id);

        // Преобразуем коллекцию в массив и добавляем поле icon, если оно отсутствует
        $products = $products->map(function ($item) {
            $item->icon = $item->icon ?? 'images/shop/placeholder.svg';
            return $item;
        })->toArray();

        return response()->json([
            'products' => $products,
        ]);
    }

    /**
     * Добавить или редактировать товар
     *
     * @param ShopRequest $request
     * @return JsonResponse
     */
    public function addEdit(ShopRequest $request): JsonResponse
    {
        try {
            $store = $this->shopService->addOrEdit($request->validated());

            return response()->json([
                'success' => true,
                'data' => $store,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Создать запись о списании товара
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function storeOutSave(Request $request): JsonResponse
    {
        $request->validate([
            'position' => 'required|integer|exists:store,id',
            'num' => 'required|integer|min:1',
            'description' => 'nullable|string|max:1000',
            'user_id' => 'required|integer|exists:users,id',
            'club_id' => 'required|integer|exists:club,id',
            'type_id' => 'required|integer|exists:store_operation_type,id',
        ]);

        $result = $this->shopService->createStoreOut($request->only([
            'position', 'num', 'description', 'user_id', 'club_id', 'type_id'
        ]));

        return response()->json([
            'success' => $result,
        ]);
    }

    /**
     * Добавить товар на склад
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function addToWarehouse(Request $request): JsonResponse
    {
        $request->validate([
            'store_id' => 'required|integer|exists:store,id',
            'club_id' => 'required|integer|exists:club,id',
            'user_id' => 'required|integer|exists:users,id',
            'product' => 'required|json',
        ]);

        $product = json_decode($request->product, true);

        $validated = array_merge($request->only(['store_id', 'club_id', 'user_id']), [
            'product' => $product,
        ]);

        $result = $this->shopService->addToWarehouse($validated);

        return response()->json([
            'success' => $result,
        ]);
    }

    /**
     * Получить типы операций склада
     *
     * @return JsonResponse
     */
    public function getStoreOparationType(): JsonResponse
    {
        $types = $this->shopService->getOperationTypes();

        return response()->json($types);
    }

    /**
     * Найти клиента по логину
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function searchClient(Request $request): JsonResponse
    {
        $request->validate([
            'club_id' => 'required|integer|exists:club,id',
            'login' => 'required|string|max:255',
        ]);

        $client = \App\Models\Client::where('club_id', $request->club_id)
            ->where('login', 'ILIKE', $request->login)
            ->first();

        if (!$client) {
            return response()->json(null, 404);
        }

        return response()->json($client);
    }
}
