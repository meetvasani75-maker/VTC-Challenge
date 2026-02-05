<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class NoteControllerTest extends WebTestCase
{
    public function testNotesRequiresAuth()
    {
        $client = static::createClient();
        $client->request('GET', '/notes');
        $this->assertTrue($client->getResponse()->isRedirect());
    }
}
