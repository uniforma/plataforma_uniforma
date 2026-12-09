<?php

use App\Rules\ValidCpf;

it('accepts valid CPFs with or without formatting', function () {
    expect(ValidCpf::isValid('529.982.247-25'))->toBeTrue()
        ->and(ValidCpf::isValid('11144477735'))->toBeTrue()
        ->and(ValidCpf::digits('390.533.447-05'))->toBe('39053344705');
});

it('rejects invalid digits, repeated digits and incomplete CPFs', function () {
    expect(ValidCpf::isValid('529.982.247-26'))->toBeFalse()
        ->and(ValidCpf::isValid('111.111.111-11'))->toBeFalse()
        ->and(ValidCpf::isValid('5299822472'))->toBeFalse();
});
