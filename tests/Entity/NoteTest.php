<?php

namespace App\Tests\Entity;

use App\Entity\Note;
use PHPUnit\Framework\TestCase;

class NoteTest extends TestCase
{
    public function testDefaultStatus()
    {
        $n = new Note();
        $this->assertSame('new', $n->getStatus());
    }

    public function testSettersGetters()
    {
        $n = new Note();
        $n->setTitle('T')->setContent('C')->setCategory('cat')->setStatus('todo');
        $this->assertSame('T', $n->getTitle());
        $this->assertSame('C', $n->getContent());
        $this->assertSame('cat', $n->getCategory());
        $this->assertSame('todo', $n->getStatus());
    }
}
