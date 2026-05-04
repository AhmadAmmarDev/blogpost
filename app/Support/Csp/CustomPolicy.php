<?php

namespace App\Support\Csp;

use Spatie\Csp\Directive;
use Spatie\Csp\Policies\Basic;

class CustomPolicy extends Basic
{
    public function configure()
    {
        parent::configure();

        $this
            ->addDirective(Directive::SCRIPT, ['self', 'unsafe-inline'])
            ->addDirective(Directive::STYLE, ['self', 'unsafe-inline', 'https://fonts.bunny.net'])
            ->addDirective(Directive::FONT, ['self', 'https://fonts.bunny.net'])
            ->addDirective(Directive::IMG, [
                'self',
                'data:',
                'https:',
            ]);
    }
}
