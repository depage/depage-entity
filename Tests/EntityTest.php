<?php

use PHPUnit\Framework\TestCase;

/**
 * concrete entity used for testing the abstract base class
 **/
class TestEntity extends \Depage\Entity\Entity
{
    static protected $fields = [
        "id" => null,
        "name" => "",
        "count" => 0,
    ];

    static protected $primary = ["id"];
}

/**
 * an entity without a primary key
 *
 * The base class has no table and therefore no primary key, so a subclass that
 * is not stored in a table must not have to declare one. Entity::__set() reads
 * the property, which used to fail with "Access to undeclared static property"
 * when the subclass left it out.
 **/
class TestEntityNoPrimary extends \Depage\Entity\Entity
{
    static protected $fields = [
        "name" => "",
    ];
}

/**
 * General tests for the entity base class.
 **/
class EntityTest extends TestCase
{
    // {{{ testDefaultsFromFields()
    public function testDefaultsFromFields()
    {
        $entity = new TestEntity();

        $this->assertNull($entity->id);
        $this->assertSame("", $entity->name);
        $this->assertSame(0, $entity->count);
    }
    // }}}
    // {{{ testSetAndGetData()
    public function testSetAndGetData()
    {
        $entity = new TestEntity();
        $entity->name = "test";

        $this->assertSame("test", $entity->name);
    }
    // }}}
    // {{{ testSetDataArray()
    public function testSetDataArray()
    {
        $entity = new TestEntity();
        $entity->setData([
            "name" => "from array",
            "count" => 7,
        ]);

        $this->assertSame("from array", $entity->name);
        $this->assertSame(7, $entity->count);
    }
    // }}}
    // {{{ testSetDataSkipsPrimary()
    public function testSetDataSkipsPrimary()
    {
        // primary keys are not writable through the magic setter
        $entity = new TestEntity();
        $entity->setData([
            "id" => 5,
            "name" => "no id",
        ]);

        $this->assertNull($entity->id);
        $this->assertSame("no id", $entity->name);
    }
    // }}}
    // {{{ testJsonSerialize()
    public function testJsonSerialize()
    {
        $entity = new TestEntity();
        $entity->setData([
            "name" => "serialized",
            "count" => 3,
        ]);

        $this->assertSame([
            "id" => null,
            "name" => "serialized",
            "count" => 3,
        ], $entity->jsonSerialize());

        $this->assertSame(
            '{"id":null,"name":"serialized","count":3}',
            json_encode($entity)
        );
    }
    // }}}
    // {{{ testMagicGetSetCall()
    public function testMagicGetSetCall()
    {
        $entity = new TestEntity();

        $entity->setName("via magic");
        $this->assertSame("via magic", $entity->getName());
    }
    // }}}
    // {{{ testIsset()
    public function testIsset()
    {
        $entity = new TestEntity();

        $this->assertTrue(isset($entity->name));
    }
    // }}}
    // {{{ testGetUnknownProperty()
    public function testGetUnknownProperty()
    {
        $entity = new TestEntity();

        // unknown properties resolve to null and raise a warning
        $this->assertNull(@$entity->unknownProperty);
    }
    // }}}
    // {{{ testSleep()
    public function testSleep()
    {
        $entity = new TestEntity();
        $entity->name = "sleepy";

        $serialized = serialize($entity);
        $unserialized = unserialize($serialized);

        $this->assertInstanceOf(TestEntity::class, $unserialized);
        $this->assertSame("sleepy", $unserialized->name);
    }
    // }}}
    // {{{ testSetWithoutPrimary()
    /**
     * @brief testSetWithoutPrimary
     *
     * An entity that is not stored in a table has no primary key. Setting a
     * field must not require one.
     *
     * @return  void
     */
    public function testSetWithoutPrimary()
    {
        $entity = new TestEntityNoPrimary();
        $entity->name = "test";

        $this->assertSame("test", $entity->name);
    }
    // }}}
}

/* vim:set ft=php sw=4 sts=4 fdm=marker et : */
