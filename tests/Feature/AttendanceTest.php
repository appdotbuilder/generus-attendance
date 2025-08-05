<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Session;
use Tests\TestCase;

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that welcome page loads correctly.
     */
    public function test_welcome_page_loads()
    {
        $response = $this->get('/');
        
        $response->assertStatus(200);
        $response->assertViewIs('welcome');
        $response->assertSee('Aplikasi Kehadiran Generus');
    }
    
    /**
     * Test guru login with valid credentials.
     */
    public function test_guru_login_with_valid_credentials()
    {
        $response = $this->post(route('attendance.store'), [
            'username' => 'guru0001',
            'password' => 'guru1234567890',
            'login_type' => 'guru'
        ]);
        
        $response->assertRedirect(route('attendance.show', 1));
        $response->assertSessionHas('success', 'Login berhasil!');
        
        // Check if user session is set
        $this->assertArrayHasKey('current_user', session()->all());
        $this->assertEquals('guru0001', session('current_user.name'));
        $this->assertEquals('guru', session('current_user.role'));
    }
    
    /**
     * Test koordinator login with valid credentials.
     */
    public function test_koordinator_login_with_valid_credentials()
    {
        $response = $this->post(route('attendance.store'), [
            'username' => 'Ahmad Faqih Fajrin',
            'password' => 'Ahfin2615039798',
            'login_type' => 'koordinator'
        ]);
        
        $response->assertRedirect(route('attendance.show', 1));
        $response->assertSessionHas('success', 'Login berhasil!');
        
        // Check if user session is set
        $this->assertEquals('Ahmad Faqih Fajrin', session('current_user.name'));
        $this->assertEquals('koordinator', session('current_user.role'));
    }
    
    /**
     * Test login with invalid credentials.
     */
    public function test_login_with_invalid_credentials()
    {
        $response = $this->post(route('attendance.store'), [
            'username' => 'invalid',
            'password' => 'wrong',
            'login_type' => 'guru'
        ]);
        
        $response->assertRedirect();
        $response->assertSessionHas('error', 'Username atau password salah!');
    }
    
    /**
     * Test dashboard access when logged in.
     */
    public function test_dashboard_access_when_logged_in()
    {
        // Set session data
        Session::put('current_user', [
            'name' => 'guru0001',
            'role' => 'guru'
        ]);
        
        $response = $this->get('/dashboard');
        
        $response->assertStatus(200);
        $response->assertViewIs('dashboard');
        $response->assertSee('Dashboard Guru Pengajar');
        $response->assertSee('guru0001');
    }
    
    /**
     * Test dashboard redirects to home when not logged in.
     */
    public function test_dashboard_redirects_when_not_logged_in()
    {
        $response = $this->get('/dashboard');
        
        $response->assertRedirect(route('attendance.index'));
    }
    
    /**
     * Test logout functionality.
     */
    public function test_logout_functionality()
    {
        // Set session data
        Session::put('current_user', [
            'name' => 'guru0001',
            'role' => 'guru'
        ]);
        
        $response = $this->delete(route('attendance.destroy', 1));
        
        $response->assertRedirect(route('attendance.index'));
        $response->assertSessionHas('success', 'Berhasil keluar dari sistem.');
        $this->assertNull(session('current_user'));
    }
    
    /**
     * Test home redirects to dashboard when logged in.
     */
    public function test_home_redirects_to_dashboard_when_logged_in()
    {
        // Set session data
        Session::put('current_user', [
            'name' => 'guru0001',
            'role' => 'guru'
        ]);
        
        $response = $this->get('/');
        
        $response->assertStatus(200);
        $response->assertViewIs('dashboard');
    }
}