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
            ->addDirective(Directive::SCRIPT, 'unsafe-inline')
            ->addDirective(Directive::STYLE, 'unsafe-inline')
            ->addDirective(Directive::IMG, [
                'self',
                'data:',
                'https:',
            ]);
    }
}
