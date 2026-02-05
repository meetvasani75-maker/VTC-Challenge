<?php

namespace App\Tests\Entity;

use App\Entity\User;
use PHPUnit\Framework\TestCase;

class UserTest extends TestCase
{
    public function testRolesAlwaysContainsUser()
    {
        $u = new User();
        $u->setRoles(['ROLE_ADMIN']);
        $this->assertContains('ROLE_USER', $u->getRoles());
    }

    public function testVerifiedFlag()
    {
        $u = new User();
        $this->assertFalse($u->isVerified());
        $u->setIsVerified(true);
        $this->assertTrue($u->isVerified());
    }
}
