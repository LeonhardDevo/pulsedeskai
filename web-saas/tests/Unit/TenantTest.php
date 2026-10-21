<?php

namespace Tests\Unit;

use App\Models\Tenant;
use Tests\TestCase;

class TenantTest extends TestCase
{
    public function test_masked_api_key_hides_the_middle_of_the_key(): void
    {
        $tenant = new Tenant(['ai_api_key' => 'sk-or-v1-1234567890abcdef']);

        $this->assertSame('sk-or-••••••••cdef', $tenant->masked_api_key);
    }

    public function test_masked_api_key_fully_hides_short_keys_and_is_null_without_key(): void
    {
        $this->assertSame('••••••••', (new Tenant(['ai_api_key' => 'short']))->masked_api_key);
        $this->assertNull((new Tenant)->masked_api_key);
    }

    public function test_quota_is_available_only_for_active_subscriptions_below_the_limit(): void
    {
        $tenant = new Tenant(['monthly_quota' => 100, 'used_quota' => 99, 'subscription_status' => 'active']);
        $this->assertTrue($tenant->hasAvailableQuota());

        $tenant->used_quota = 100;
        $this->assertFalse($tenant->hasAvailableQuota());

        $tenant->used_quota = 0;
        $tenant->subscription_status = 'past_due';
        $this->assertFalse($tenant->hasAvailableQuota());
    }
}
