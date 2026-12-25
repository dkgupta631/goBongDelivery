<?php
namespace App\Providers;
use Illuminate\Support\ServiceProvider;

use BezhanSalleh\FilamentLanguageSwitch\Enums\Placement;
use BezhanSalleh\FilamentLanguageSwitch\LanguageSwitch;
use Illuminate\Support\Facades\Storage;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Columns\ImageColumn;

use Filament\Facades\Filament;
use Filament\Support\Assets\Js;
use Filament\Support\Facades\FilamentAsset;

use Inertia\Inertia;
use App\Models\Language;
use Illuminate\Support\Facades\Session;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Laravel Cloud wipes the local disk on every deploy, so uploads go to the bucket when
        // one is the default disk. Cloud adds that disk at runtime, so this can't live in config/.
        $default = config('filesystems.default');
        if (config("filesystems.disks.{$default}.driver") === 's3') {
            config([
                'filesystems.uploads' => $default,
                'filament.default_filesystem_disk' => $default,
            ]);

            // Buckets reject per-file "public" permissions; the bucket itself is public.
            FileUpload::configureUsing(fn (FileUpload $upload) => $upload->visibility('private'));

            // Avoid one bucket request per table row.
            ImageColumn::configureUsing(fn (ImageColumn $column) => $column->checkFileExistence(false));
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {

         // Share languages globally with all Inertia pages for Website START
        Inertia::share([
            'languages' => function () {
                return \App\Models\Language::where('status', 1)
                    ->orderBy('order')
                    ->select('*')
                    ->get();
            },
             'locale' => fn () => Session::get('locale', 'en'), // 👈 share current locale
        ]);
        
         // Share languages globally with all Inertia pages for Website END
        $adminScript = resource_path('js/AdminCustom.js');
        if (file_exists($adminScript)) {
            FilamentAsset::register([
                Js::make('custom-scriptdd', $adminScript),
            ]);
        }

        // The query stays inside the closure: there is no database while Laravel Cloud builds the app.
        LanguageSwitch::configureUsing(function (LanguageSwitch $languageSwitch) {
            $languages = Language::get();

            $languageSwitch
                ->locales($languages->pluck('code')->all())
                ->visible(outsidePanels: true)
                ->labels($languages->pluck('name')->all())
                ->flags($languages->mapWithKeys(fn ($language) => [
                    $language->code => Storage::disk(config('filesystems.uploads'))->url($language->icon ?? ''),
                ])->all())
                ->outsidePanelPlacement(Placement::TopCenter);
        });
    }
}
