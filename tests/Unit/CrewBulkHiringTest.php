<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\CrewMember;

class CrewBulkHiringTest extends TestCase
{
    public function test_calculate_base_pay_rates()
    {
        // Test captain rates
        $captainRates = CrewMember::calculateBasePayRates('captain');
        $this->assertEquals(8000, $captainRates['monthly']);
        $this->assertEquals(150, $captainRates['hourly']);

        // Test first officer rates
        $foRates = CrewMember::calculateBasePayRates('first_officer');
        $this->assertEquals(5000, $foRates['monthly']);
        $this->assertEquals(100, $foRates['hourly']);

        // Test flight attendant rates
        $faRates = CrewMember::calculateBasePayRates('flight_attendant');
        $this->assertEquals(3000, $faRates['monthly']);
        $this->assertEquals(50, $faRates['hourly']);

        // Test invalid role falls back to flight_attendant
        $invalidRates = CrewMember::calculateBasePayRates('invalid_role');
        $this->assertEquals(3000, $invalidRates['monthly']);
        $this->assertEquals(50, $invalidRates['hourly']);
    }

    public function test_generate_random_name()
    {
        $name = CrewMember::generateRandomName();
        
        $this->assertIsArray($name);
        $this->assertArrayHasKey('first_name', $name);
        $this->assertArrayHasKey('last_name', $name);
        $this->assertIsString($name['first_name']);
        $this->assertIsString($name['last_name']);
        $this->assertNotEmpty($name['first_name']);
        $this->assertNotEmpty($name['last_name']);
    }

    public function test_crew_roles_constant()
    {
        $roles = CrewMember::ROLES;
        
        $this->assertArrayHasKey('captain', $roles);
        $this->assertArrayHasKey('first_officer', $roles);
        $this->assertArrayHasKey('flight_attendant', $roles);
        
        $this->assertEquals('Captain', $roles['captain']);
        $this->assertEquals('First Officer', $roles['first_officer']);
        $this->assertEquals('Flight Attendant', $roles['flight_attendant']);
    }

    public function test_base_pay_rates_constant()
    {
        $rates = CrewMember::BASE_PAY_RATES;
        
        // Check all roles exist
        $this->assertArrayHasKey('captain', $rates);
        $this->assertArrayHasKey('first_officer', $rates);
        $this->assertArrayHasKey('flight_attendant', $rates);
        
        // Check captain rates
        $this->assertEquals(8000, $rates['captain']['monthly']);
        $this->assertEquals(150, $rates['captain']['hourly']);
        
        // Check first officer rates
        $this->assertEquals(5000, $rates['first_officer']['monthly']);
        $this->assertEquals(100, $rates['first_officer']['hourly']);
        
        // Check flight attendant rates
        $this->assertEquals(3000, $rates['flight_attendant']['monthly']);
        $this->assertEquals(50, $rates['flight_attendant']['hourly']);
    }
}