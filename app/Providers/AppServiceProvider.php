<?php

namespace App\Providers;

use App\Models\AppPay;
use App\Models\Booking;
use App\Models\Cashbox;
use App\Models\CashboxSetting;
use App\Models\Client;
use App\Models\Club;
use App\Models\ClubSteamAccount;
use App\Models\Finance;
use App\Models\Game;
use App\Models\Map;
use App\Models\Position;
use App\Models\Price;
use App\Models\Promo;
use App\Models\Store;
use App\Models\StoreCreate;
use App\Models\StoreOut;
use App\Models\Task;
use App\Models\User;
use App\Models\UserAccess;
use App\Models\UserGroup;
use App\Models\UserSetting;
use App\Models\Zone;
use App\Policies\BookingPolicy;
use App\Policies\ClientPolicy;
use App\Policies\FinancePolicy;
use App\Policies\GamePolicy;
use App\Policies\MapPolicy;
use App\Policies\PositionPolicy;
use App\Policies\PricePolicy;
use App\Policies\PromoPolicy;
use App\Policies\ShopPolicy;
use App\Policies\TaskPolicy;
use App\Policies\UserGroupPolicy;
use App\Policies\ZonePolicy;
use App\Repositories\BookingRepository;
use App\Repositories\ClientRepository;
use App\Repositories\ControlRepository;
use App\Repositories\CustomerPurchasesRepository;
use App\Repositories\DashboardRepository;
use App\Repositories\DesignRepository;
use App\Repositories\ExportRepository;
use App\Repositories\FinanceRepository;
use App\Repositories\GameRepository;
use App\Repositories\HistoryRepository;
use App\Repositories\LicensesRepository;
use App\Repositories\MapRepository;
use App\Repositories\PayTerminalRepository;
use App\Repositories\PositionRepository;
use App\Repositories\PromoRepository;
use App\Repositories\ReceiptRepository;
use App\Repositories\RegistrationRepository;
use App\Repositories\ReturnInfoRepository;
use App\Repositories\SendToAdminRepository;
use App\Repositories\ShopRepository;
use App\Repositories\SoundRepository;
use App\Repositories\TariffRepository;
use App\Repositories\TariffStatisticRepository;
use App\Repositories\TaskRepository;
use App\Repositories\TestRepository;
use App\Repositories\UserAccessRepository;
use App\Repositories\UserGroupRepository;
use App\Repositories\UserInfoRepository;
use App\Repositories\UserRepository;
use App\Repositories\ZoneRepository;
use App\Services\BookingService;
use App\Services\ClientService;
use App\Services\CustomerPurchasesService;
use App\Services\DashboardService;
use App\Services\DesignService;
use App\Services\ExportService;
use App\Services\FinanceService;
use App\Services\GameService;
use App\Services\HistoryService;
use App\Services\LicensesService;
use App\Services\MapService;
use App\Services\PayTerminalService;
use App\Services\PositionService;
use App\Services\PromoService;
use App\Services\ReceiptService;
use App\Services\RegistrationService;
use App\Services\ReturnInfoService;
use App\Services\SendToAdminService;
use App\Services\ShiftService;
use App\Services\ShopService;
use App\Services\SoundService;
use App\Services\TariffService;
use App\Services\TariffStatisticService;
use App\Services\TaskService;
use App\Services\TestService;
use App\Services\UserAccessService;
use App\Services\UserGroupService;
use App\Services\UserInfoService;
use App\Services\UserService;
use App\Services\ZoneService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Repositories
        $this->app->singleton(FinanceRepository::class, FinanceRepository::class);
        $this->app->singleton(ControlRepository::class, ControlRepository::class);
        $this->app->singleton(BookingRepository::class, BookingRepository::class);
        $this->app->singleton(ShopRepository::class, ShopRepository::class);
        $this->app->singleton(TaskRepository::class, TaskRepository::class);
        $this->app->singleton(MapRepository::class, MapRepository::class);
        $this->app->singleton(UserRepository::class, UserRepository::class);
        $this->app->singleton(GameRepository::class, GameRepository::class);
        $this->app->singleton(PromoRepository::class, PromoRepository::class);
        $this->app->singleton(ZoneRepository::class, ZoneRepository::class);
        $this->app->singleton(TariffRepository::class, TariffRepository::class);
        $this->app->singleton(ClientRepository::class, ClientRepository::class);
        $this->app->singleton(DashboardRepository::class, DashboardRepository::class);
        $this->app->singleton(HistoryRepository::class, HistoryRepository::class);
        $this->app->singleton(LicensesRepository::class, LicensesRepository::class);
        $this->app->singleton(PayTerminalRepository::class, PayTerminalRepository::class);
        $this->app->singleton(PositionRepository::class, PositionRepository::class);
        $this->app->singleton(ReceiptRepository::class, ReceiptRepository::class);
        $this->app->singleton(ReturnInfoRepository::class, ReturnInfoRepository::class);
        $this->app->singleton(TariffStatisticRepository::class, TariffStatisticRepository::class);
        $this->app->singleton(UserInfoRepository::class, UserInfoRepository::class);
        $this->app->singleton(UserGroupRepository::class, UserGroupRepository::class);
        $this->app->singleton(UserAccessRepository::class, UserAccessRepository::class);
        $this->app->singleton(ExportRepository::class, ExportRepository::class);
        $this->app->singleton(CustomerPurchasesRepository::class, CustomerPurchasesRepository::class);
        $this->app->singleton(SoundRepository::class, SoundRepository::class);
        $this->app->singleton(RegistrationRepository::class, RegistrationRepository::class);
        $this->app->singleton(SendToAdminRepository::class, SendToAdminRepository::class);
        $this->app->singleton(TestRepository::class, TestRepository::class);
        $this->app->singleton(DesignRepository::class, DesignRepository::class);

        // Services
        $this->app->singleton(FinanceService::class, function ($app) {
            return new FinanceService($app->make(FinanceRepository::class));
        });

        $this->app->singleton(ShiftService::class, function ($app) {
            return new ShiftService(
                $app->make(FinanceRepository::class),
                $app->make(ControlRepository::class)
            );
        });

        $this->app->singleton(BookingService::class, function ($app) {
            return new BookingService($app->make(BookingRepository::class));
        });

        $this->app->singleton(ShopService::class, function ($app) {
            return new ShopService($app->make(ShopRepository::class));
        });

        $this->app->singleton(TaskService::class, function ($app) {
            return new TaskService($app->make(TaskRepository::class));
        });

        $this->app->singleton(MapService::class, function ($app) {
            return new MapService($app->make(MapRepository::class));
        });

        $this->app->singleton(UserService::class, function ($app) {
            return new UserService($app->make(UserRepository::class));
        });

        $this->app->singleton(GameService::class, function ($app) {
            return new GameService($app->make(GameRepository::class));
        });

        $this->app->singleton(PromoService::class, function ($app) {
            return new PromoService($app->make(PromoRepository::class));
        });

        $this->app->singleton(ZoneService::class, function ($app) {
            return new ZoneService($app->make(ZoneRepository::class));
        });

        $this->app->singleton(TariffService::class, function ($app) {
            return new TariffService($app->make(TariffRepository::class));
        });

        $this->app->singleton(ClientService::class, function ($app) {
            return new ClientService($app->make(ClientRepository::class));
        });

        $this->app->singleton(DashboardService::class, function ($app) {
            return new DashboardService($app->make(DashboardRepository::class));
        });

        $this->app->singleton(HistoryService::class, function ($app) {
            return new HistoryService($app->make(HistoryRepository::class));
        });

        $this->app->singleton(LicensesService::class, function ($app) {
            return new LicensesService($app->make(LicensesRepository::class));
        });

        $this->app->singleton(PayTerminalService::class, function ($app) {
            return new PayTerminalService($app->make(PayTerminalRepository::class));
        });

        $this->app->singleton(PositionService::class, function ($app) {
            return new PositionService($app->make(PositionRepository::class));
        });

        $this->app->singleton(ReceiptService::class, function ($app) {
            return new ReceiptService($app->make(ReceiptRepository::class));
        });

        $this->app->singleton(ReturnInfoService::class, function ($app) {
            return new ReturnInfoService($app->make(ReturnInfoRepository::class));
        });

        $this->app->singleton(TariffStatisticService::class, function ($app) {
            return new TariffStatisticService($app->make(TariffStatisticRepository::class));
        });

        $this->app->singleton(UserInfoService::class, function ($app) {
            return new UserInfoService($app->make(UserInfoRepository::class));
        });

        $this->app->singleton(UserGroupService::class, function ($app) {
            return new UserGroupService($app->make(UserGroupRepository::class));
        });

        $this->app->singleton(UserAccessService::class, function ($app) {
            return new UserAccessService($app->make(UserAccessRepository::class));
        });

        $this->app->singleton(ExportService::class, function ($app) {
            return new ExportService($app->make(ExportRepository::class));
        });

        $this->app->singleton(CustomerPurchasesService::class, function ($app) {
            return new CustomerPurchasesService($app->make(CustomerPurchasesRepository::class));
        });

        $this->app->singleton(SoundService::class, function ($app) {
            return new SoundService($app->make(SoundRepository::class));
        });

        $this->app->singleton(RegistrationService::class, function ($app) {
            return new RegistrationService($app->make(RegistrationRepository::class));
        });

        $this->app->singleton(SendToAdminService::class, function ($app) {
            return new SendToAdminService($app->make(SendToAdminRepository::class));
        });

        $this->app->singleton(TestService::class, function ($app) {
            return new TestService($app->make(TestRepository::class));
        });

        $this->app->singleton(DesignService::class, function ($app) {
            return new DesignService($app->make(DesignRepository::class));
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register policies
        Gate::policy(Finance::class, FinancePolicy::class);
        Gate::policy(Booking::class, BookingPolicy::class);
        Gate::policy(Store::class, ShopPolicy::class);
        Gate::policy(Task::class, TaskPolicy::class);
        Gate::policy(Map::class, MapPolicy::class);
        Gate::policy(Client::class, ClientPolicy::class);
        Gate::policy(Game::class, GamePolicy::class);
        Gate::policy(Promo::class, PromoPolicy::class);
        Gate::policy(Zone::class, ZonePolicy::class);
        Gate::policy(Price::class, PricePolicy::class);
        Gate::policy(Position::class, PositionPolicy::class);
        Gate::policy(Cashbox::class, FinancePolicy::class);
        Gate::policy(CashboxSetting::class, FinancePolicy::class);
        Gate::policy(ClubSteamAccount::class, GamePolicy::class);
        Gate::policy(UserSetting::class, PositionPolicy::class);
        Gate::policy(UserGroup::class, UserGroupPolicy::class);
        Gate::policy(StoreCreate::class, ShopPolicy::class);
        Gate::policy(StoreOut::class, ShopPolicy::class);
        Gate::policy(UserAccess::class, PositionPolicy::class);
        Gate::policy(AppPay::class, ShopPolicy::class);
        Gate::policy(Club::class, FinancePolicy::class);
        Gate::policy(User::class, PositionPolicy::class);
        Gate::policy(ClubSetting::class, FinancePolicy::class);
    }
}
