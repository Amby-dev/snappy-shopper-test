# Snappy Shopper Tech Test

```
Welcome! This assessment evaluates your backend development skills using PHP 8.1+ (Laravel 10+ preferred).

Goal: Build a backend service for store management, inventory, and order routing for a quick-commerce platform. Estimated Time: 3–4 hours (do not spend more than 4 hours).

Requirements:
"Implement console command import:postcodes to import UK postcode data with lat/lon"
"API endpoints:"
"POST /api/stores (store creation)"
"GET /api/stores/nearby (nearby stores discovery)"
"GET /api/stores/can-deliver (delivery feasibility)"
"Database: relational DB (MySQL/PostgreSQL), proper indexes for geospatial queries, migrations, seeders"
"Code quality: PSR-12, type hints, error handling, separation of concerns"
"Tests: unit + integration tests, edge cases"
"Documentation: README with setup, API docs, database schema diagram, reflection on architecture"

Optional / Bonus: Docker setup, caching, operating hours, delivery time estimation, API authentication, performance benchmarks

Submission:
"GitHub/GitLab repository with code"
"README and documentation"
"Tests passing"
```

## Requirements

- Docker

## Setup

Copy the example environment file.

```
cp .env.example .env
```

Install PHP dependencies via Docker.

```
docker run --rm -v $(pwd):/opt -w /opt laravelsail/php84-composer:latest composer install
```

Alias sail command

> ```
> alias sail='./vendor/bin/sail'
> ```
> Otherwise, replace `sail` with `./vendor/bin/sail` in the commands below.

Start the containers.

```
sail up -d
```

Generate the application key.

```
sail artisan key:generate
```

Run the migrations.

```
sail artisan migrate
```

Import the postcode data. Use `--subset` for a smaller dataset and / or `--force` to truncate and reimport.

```
sail artisan import:postcodes
```

Seed the sample stores + postcodes.

```
sail artisan db:seed
```

## Tests

Run the full test suite.

```
sail test
```

## Api Docs

| Method | Endpoint                                                                                              | Params                                                                                                                                                                                                                                                                                                                                                                                                                                                                      |
|--------|-------------------------------------------------------------------------------------------------------|-----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
| GET | /api/v1/stores/nearby <br><br> return nearby stores                                                          | **Option 1: Postcode Search**<br>• `postcode` (required) - A valid postcode from the postcodes table (string)<br>• `radius` (optional) - Search radius in KM (integer, 1-100)<br><br>**Option 2: Coordinate Search**<br>• `latitude` (required) - Valid latitude coordinate (decimal)<br>• `longitude` (required) - Valid longitude coordinate (decimal)<br>• `radius` (optional) - Search radius in KM (integer, 1-100)<br><br>Cannot mix postcode with latitude/longitude |
| GET | /api/v1/stores/can-deliver <br><br> return nearby stores that can deliver based on their `delivery_distance` | **Option 1: Postcode Search**<br>• `postcode` (required) - A valid postcode from the postcodes table (string)<br><br>**Option 2: Coordinate Search**<br>• `latitude` (required) - Valid latitude coordinate (decimal)<br>• `longitude` (required) - Valid longitude coordinate (decimal)<br><br>Cannot mix postcode with latitude/longitude                                                                                                                                 |
| GET | /api/v1/stores/{store} <br><br> return a single store, with optional distance to that store                  | • `latitude` (optional) - Valid latitude coordinate (decimal)<br>• `longitude` (optional) - Valid longitude coordinate (decimal)<br><br>If both provided, the response includes a `distance` field. `latitude` and `longitude` are required together. If not provided, the `distance` returned will be null                                                                                                                                                                 |
| POST | /api/v1/stores <br><br> create a new store                                                                   | • `name` (required) - Store name (string, 3-255 chars, unique)<br>• `description` (optional) - Store description (string, max 1000 chars)<br>• `latitude` (required) - Valid latitude coordinate (decimal)<br>• `longitude` (required) - Valid longitude coordinate (decimal)<br>• `delivery_distance` (optional) - Delivery range in KM (integer, 10-100, default 50)                                                                                                      |

### Examples

### Nearby

#### Postcode Search

http://localhost/api/v1/stores/nearby?postcode=G2%201DY&radius=50

<details>
<summary>Result</summary>

```json
{
    "data": [
        {
            "id": 4,
            "name": "Andy's Chilli Pizzas",
            "description": "Homegrown chillis on magnificent pizzas",
            "location": {
                "type": "Point",
                "coordinates": {
                    "lat": 55.8642,
                    "lng": -4.2518
                }
            },
            "delivery_distance": 10,
            "distance": 389.982370975454,
            "created_at": "2026-02-10T18:24:02.000000Z",
            "updated_at": "2026-02-10T18:24:02.000000Z"
        }
    ],
    "links": {
        "first": "http://localhost/api/v1/stores/nearby?page=1",
        "last": "http://localhost/api/v1/stores/nearby?page=1",
        "prev": null,
        "next": null
    },
    "meta": {
        "current_page": 1,
        "from": 1,
        "last_page": 1,
        "links": [
            {
                "url": null,
                "label": "&laquo; Previous",
                "page": null,
                "active": false
            },
            {
                "url": "http://localhost/api/v1/stores/nearby?page=1",
                "label": "1",
                "page": 1,
                "active": true
            },
            {
                "url": null,
                "label": "Next &raquo;",
                "page": null,
                "active": false
            }
        ],
        "path": "http://localhost/api/v1/stores/nearby",
        "per_page": 10,
        "to": 1,
        "total": 1
    }
}
```

</details>

#### Coordinate Search

http://localhost/api/v1/stores/nearby?latitude=53.48&longitude=-2.24&radius=5

<details>
<summary>Result</summary>

```json
{
    "data": [
        {
            "id": 5,
            "name": "Hollie's Harvest of Darkness",
            "description": "Gothic farm shop with locally sourced produce",
            "location": {
                "type": "Point",
                "coordinates": {
                    "lat": 53.4808,
                    "lng": -2.2426
                }
            },
            "delivery_distance": 50,
            "distance": 193.683677946814,
            "created_at": "2026-02-10T18:24:02.000000Z",
            "updated_at": "2026-02-10T18:24:02.000000Z"
        }
    ],
    "links": {
        "first": "http://localhost/api/v1/stores/nearby?page=1",
        "last": "http://localhost/api/v1/stores/nearby?page=1",
        "prev": null,
        "next": null
    },
    "meta": {
        "current_page": 1,
        "from": 1,
        "last_page": 1,
        "links": [
            {
                "url": null,
                "label": "&laquo; Previous",
                "page": null,
                "active": false
            },
            {
                "url": "http://localhost/api/v1/stores/nearby?page=1",
                "label": "1",
                "page": 1,
                "active": true
            },
            {
                "url": null,
                "label": "Next &raquo;",
                "page": null,
                "active": false
            }
        ],
        "path": "http://localhost/api/v1/stores/nearby",
        "per_page": 10,
        "to": 1,
        "total": 1
    }
}
```

</details>

### Can Deliver

#### Postcode Search

http://localhost/api/v1/stores/can-deliver?postcode=G2%201DY

<details>
<summary>Result</summary>

```json
{
    "data": [
        {
            "id": 4,
            "name": "Andy's Chilli Pizzas",
            "description": "Homegrown chillis on magnificent pizzas",
            "location": {
                "type": "Point",
                "coordinates": {
                    "lat": 55.8642,
                    "lng": -4.2518
                }
            },
            "delivery_distance": 10,
            "distance": 389.982370975454,
            "created_at": "2026-02-10T18:24:02.000000Z",
            "updated_at": "2026-02-10T18:24:02.000000Z"
        }
    ],
    "links": {
        "first": "http://localhost/api/v1/stores/can-deliver?page=1",
        "last": "http://localhost/api/v1/stores/can-deliver?page=1",
        "prev": null,
        "next": null
    },
    "meta": {
        "current_page": 1,
        "from": 1,
        "last_page": 1,
        "links": [
            {
                "url": null,
                "label": "&laquo; Previous",
                "page": null,
                "active": false
            },
            {
                "url": "http://localhost/api/v1/stores/can-deliver?page=1",
                "label": "1",
                "page": 1,
                "active": true
            },
            {
                "url": null,
                "label": "Next &raquo;",
                "page": null,
                "active": false
            }
        ],
        "path": "http://localhost/api/v1/stores/can-deliver",
        "per_page": 10,
        "to": 1,
        "total": 1
    }
}
```

</details>

#### Coordinate Search

http://localhost/api/v1/stores/can-deliver?latitude=53.48&longitude=-2.24

<details>
<summary>Result</summary>

```json
{
    "data": [
        {
            "id": 5,
            "name": "Hollie's Harvest of Darkness",
            "description": "Gothic farm shop with locally sourced produce",
            "location": {
                "type": "Point",
                "coordinates": {
                    "lat": 53.4808,
                    "lng": -2.2426
                }
            },
            "delivery_distance": 50,
            "distance": 193.683677946814,
            "created_at": "2026-02-10T18:24:02.000000Z",
            "updated_at": "2026-02-10T18:24:02.000000Z"
        }
    ],
    "links": {
        "first": "http://localhost/api/v1/stores/can-deliver?page=1",
        "last": "http://localhost/api/v1/stores/can-deliver?page=1",
        "prev": null,
        "next": null
    },
    "meta": {
        "current_page": 1,
        "from": 1,
        "last_page": 1,
        "links": [
            {
                "url": null,
                "label": "&laquo; Previous",
                "page": null,
                "active": false
            },
            {
                "url": "http://localhost/api/v1/stores/can-deliver?page=1",
                "label": "1",
                "page": 1,
                "active": true
            },
            {
                "url": null,
                "label": "Next &raquo;",
                "page": null,
                "active": false
            }
        ],
        "path": "http://localhost/api/v1/stores/can-deliver",
        "per_page": 10,
        "to": 1,
        "total": 1
    }
}
```

</details>

#### Show

http://localhost/api/v1/stores/1?latitude=55.8607&longitude=-4.2514

<details>
<summary>Result</summary>

(Your result will likely vary, I did not truncate my database before this example)

```json
{
    "data": {
        "id": 1,
        "name": "Hollie's Harvest of Darkness",
        "description": "Gothic farm shop with locally sourced produce",
        "location": {
            "type": "Point",
            "coordinates": {
                "lat": 53.4808,
                "lng": -2.2426
            }
        },
        "delivery_distance": 50,
        "distance": "294.4km",
        "created_at": "2026-02-10T18:24:02.000000Z",
        "updated_at": "2026-02-10T18:24:02.000000Z"
    }
}
```

</details>

## Database Schema diagram

### My models

![img_1.png](img_1.png)

### Laravel default tables

![img_2.png](img_2.png)

## Reflection on architecture

Postgres looks like it offers better support for spatial types and perhaps I would swap out to postgres in the future.
Although there weren't really any issues encountered using MySQL for this.

## Future development

Due to time constraints there are aspects that were not added. If I had some more time I would prioritise the following:

* Adding caching to the StoreController@Show
  * Caching the base request without a provided location
  * Perhaps it would be worth it to cache with locations by losing some precision on the submitted point
* Update/Delete methods for Stores
* Add more of the bonus requirements:
  * Operating hours as a new Model that belongs to a Store
    * Allowing Stores to have many OperatingHours that they could quickly select (eg "Reduced Capacity" or "Holiday")
  * Delivery time estimation 
  * API Authentication
    * I added Laravel Sanctum but didn't make use of it
  * Swagger or similar for API docs
  * I would refactor CanDeliverRequest + NearbyRequest to be single class or Nearby should extend the CanDeliver
* The import command isn't the _**snappy**_-est and I would look to optimise this with bulk inserts rather than using upserts

# Copyright notice

The dataset for postcodes included as a csv is from https://www.freemaptools.com/download-uk-postcode-lat-lng.htm and contains the following notices

As per: https://www.ons.gov.uk/methodology/geography/licences

You may re-use this information (not including logos or Northern Ireland data) free of charge in any format or medium, under the terms of the relevant data owners' licence. In addition, the following attribution statements must be acknowledged or displayed whenever the owners data is used:

Contains Ordnance Survey data © Crown copyright and database right 2021

Contains Royal Mail data © Royal Mail copyright and database right 2021

Source: Office for National Statistics licensed under the Open Government Licence v.3.0
