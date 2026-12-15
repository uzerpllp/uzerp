<?php

test('Test lib un_fix_date', function () {
    expect(un_fix_date('2026-12-11'))->toBe('11/12/2026');
    expect(un_fix_date('11/12/2026'))->toBe('11/12/2026');
    expect(un_fix_date('2026-12-11 09:30', true))->toBe('11/12/2026 09:30');
    expect(un_fix_date('11/12/2026 09:30', true))->toBe('11/12/2026 09:30');
});