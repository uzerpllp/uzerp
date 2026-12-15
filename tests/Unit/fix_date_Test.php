<?php

test('Test lib fix_date', function () {
    expect(fix_date('11/12/2026'))->toBe('2026-12-11');
    expect(fix_date('2026-12-11'))->toBe('2026-12-11');
    expect(fix_date('11/12/2026 09:30', DATE_TIME_FORMAT))->toBe('2026-12-11 09:30');
    expect(fix_date('2026-12-11 09:30', DATE_TIME_FORMAT))->toBe('2026-12-11 09:30');
});