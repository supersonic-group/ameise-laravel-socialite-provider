<?php

namespace Supersonic\AmeiseLaravelSocialiteProvider;

use SocialiteProviders\Manager\SocialiteWasCalled;

class AmeiseExtendSocialite
{
    /**
     * Register the provider.
     *
     * @param \SocialiteProviders\Manager\SocialiteWasCalled $socialiteWasCalled
     */
    public function handle(SocialiteWasCalled $socialiteWasCalled)
    {
        $socialiteWasCalled->extendSocialite('ameise', Provider::class);
    }
}
