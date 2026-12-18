<?php

namespace Templates\Action\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class ActionTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Action';

    protected string $moduleNameLower = 'action';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
