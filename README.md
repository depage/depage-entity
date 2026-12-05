# depage-entity

**An object whose fields are declared once.**

depage-entity is a base class for objects that carry a fixed set of fields. The
fields are declared in one array, and the class takes care of defaults, of
tracking which fields changed, of the getter and setter methods and of the JSON
representation.

`PdoEntity` adds the database side: a table schema, loading by condition and a
`save()` that writes back.

## Features

- **Fields declared once.** A `$fields` array names the fields and their
  default values. It is the single place that knows the shape of the object.
- **Defaults.** A new object has every field set to its default, so reading a
  field that was never set never fails.
- **Getters and setters.** `$entity->getTitle()` and `$entity->setTitle('x')`
  work for every declared field, without writing the methods.
- **Direct property access.** `$entity->title` reads and writes the same field.
- **Change tracking.** Every field is marked dirty when it is set, so a save
  knows what to write.
- **Optional type checking.** A `$types` array makes the setters strict.
- **JSON ready.** `json_encode($entity)` uses the fields, not the private
  state of the object.
- **Database base.** `PdoEntity` provides the table name, the primary key, the
  SQL condition builder for `loadBy()` and the `onLoad()`/`onSave()` hooks.

## Requirements

- **PHP >= 8.0**
- **depage/db** for `PdoEntity`

## Installation

```sh
composer require depage/entity
```

## Usage

Declare the fields and the class is done:

```php
use Depage\Entity\Entity;

class Article extends Entity
{
    protected static $fields = [
        'id' => null,
        'title' => '',
        'body' => '',
        'published' => 0,
    ];
}

$article = new Article();

echo $article->title;            // "" — the default
$article->title = 'Hello';

echo $article->getTitle();       // "Hello"
$article->setTitle('Hi there');

echo json_encode($article);
```

Only the declared fields exist. Reading anything else warns and returns null,
and writing it is ignored, rather than creating a property:

```php
echo $article->nonexistent;     // warning, null
$article->nonexistent = 1;      // ignored
```

Set several fields at once:

```php
$article->setData(['title' => 'Hello', 'published' => 1]);
```

### A database backed entity

`PdoEntity` adds the table. A subclass declares its table, its primary key and
its `save()`:

```php
use Depage\Entity\PdoEntity;

class Article extends PdoEntity
{
    protected static $fields = [
        'id' => null,
        'title' => '',
    ];

    protected static $primary = ['id'];

    public function save()
    {
        // ...
    }
}
```

`loadBy()` builds the condition from an array, so a query does not have to
concatenate SQL:

```php
$articles = Article::loadBy($pdo, ['published' => 1], ['title' => 'ASC']);
```

The helpers `sqlConditionFor()` and `escapeLike()` build the `WHERE` clause and
escape the wildcards of a `LIKE` pattern, so a subclass only has to write the
statement.

`onLoad()` and `onSave()` are called around the database access and may be
overridden to post-process a row.

## Development

```sh
make test       # run the PHPUnit test suite
make cs         # check the code style
make compat     # check the PHP version compatibility
make doc        # generate the API documentation
```

## License (dual)

- GPL-2.0: <https://www.gnu.org/licenses/gpl-2.0.html>
- MIT: <https://opensource.org/licenses/MIT>