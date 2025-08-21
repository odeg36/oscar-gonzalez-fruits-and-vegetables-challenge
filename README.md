# 🍎🥕 Fruits and Vegetables Service Solution
Symfony RESTful service for managing fruits and vegetables collections, with robust filtering, validation, and test coverage.

## 🚀 Install & Run

To set up and start the project from the root directory, run:

```bash
# Build containers and dependencies
make build

# Start the application stack
make up

# Run database migrations
make migrate

# Seed the database with sample data
make fixtures
```

Once complete, access the app at: http://localhost:80


## Features

- Processes a `request.json` to create separate Fruit and Vegetable collections. (I edited the file so it doesn't have duplicated values)
- Collections support `add()`, `remove()`, `list()`, and flexible `search()` methods.
- Units are stored as grams; API can return values in grams or kilograms.
- Data is persisted using Doctrine ORM (database).
- API endpoints for querying and adding items, with filter support.
- Input validation and business logic are handled in the domain/service layer.
- Fully tested with PHPUnit.

## Main Changes in `src/`

- **Domain Model:**  
  - `Domain/Item.php`: Represents a fruit/vegetable item, validates input.
  - `Domain/Collection.php`, `FruitCollection.php`, `VegetableCollection.php`: Collection logic, filtering, and validation.
- **Service Layer:**  
  - `Service/CollectionService.php`: Loads, saves, and filters collections; handles business logic.
  - `Service/CollectionFilterValidator.php`: Validates and maps filter parameters.
- **Controller:**  
  - `Controller/CollectionController.php`: API endpoints for listing and adding items.
- **Persistence:**  
  - `Entity/Fruit.php`, `Entity/Vegetable.php`, `Repository/*`: Doctrine entities and repositories.

## API Usage

### 1. List Items (GET)

#### Basic Request

```
GET /api/collections/{type}?unit=grams
```

- `{type}`: `fruit` or `vegetable`
- `unit`: Optional, `grams` (default) or `kilograms`

#### With Filters

```
GET /api/collections/{type}?unit=kilograms&name=app&minUnitValue=0.1&maxUnitValue=2
```

- `name`: Partial match (case-insensitive)
- `exactName`: Exact match (case-insensitive)
- `minUnitValue`, `maxUnitValue`: Filter by value (in selected unit)
- `unit`: `grams` or `kilograms`

#### Example Response

```json
[
  {
    "name": "Apple",
    "type": "fruit",
    "unit": "grams",
    "unitValue": 150
  }
]
```

### 2. Add Item (POST)

```
POST /api/collections/{type}
Content-Type: application/json

{
  "name": "Banana",
  "grams": 120
}
```

- `{type}`: `fruit` or `vegetable`
- `name`: Item name (required)
- `grams`: Value in grams (required)

#### Example Response

```json
{ "status": "ok" }
```

### Error Handling

- Missing or invalid fields return HTTP 400 with error message.

## Running Tests

From the root directory, run:

```sh
make test
```

Or for full output:

```sh
vendor/bin/phpunit
```

