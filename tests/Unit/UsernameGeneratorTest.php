<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\Student;
use App\Models\User;
use App\Support\UsernameGenerator;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class UsernameGeneratorTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);
        DB::purge('sqlite');
        Queue::fake();

        Schema::connection('sqlite')->create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('username')->nullable()->unique();
            $table->timestamps();
        });
        Schema::connection('sqlite')->create('students', function (Blueprint $table): void {
            $table->id();
            $table->string('username')->nullable()->unique();
            $table->timestamps();
        });
    }

    public function test_username_uses_the_combined_name_and_two_digit_suffix(): void
    {
        $username = UsernameGenerator::forName('Jane', 'Doe');

        $this->assertMatchesRegularExpression('/^janedoe\d{2}$/', $username);
        $this->assertTrue(UsernameGenerator::matchesName($username, 'Jane', 'Doe'));
        $this->assertFalse(UsernameGenerator::matchesName($username, 'Jane', 'Smith'));
    }

    public function test_username_generation_skips_collisions_in_user_and_student_accounts(): void
    {
        $firstUsername = UsernameGenerator::forName('Alex', 'Smith');
        Student::query()->create(['username' => $firstUsername]);

        $secondUsername = UsernameGenerator::forName('Alex', 'Smith');
        User::query()->create(['username' => $secondUsername]);

        $thirdUsername = UsernameGenerator::forName('Alex', 'Smith');

        $this->assertNotSame($firstUsername, $secondUsername);
        $this->assertNotSame($secondUsername, $thirdUsername);
        $this->assertNotSame($firstUsername, $thirdUsername);
    }
}
