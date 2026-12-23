# HTTP endpoints

The project has no public REST API. Most routes return HTML pages; a few return
JSON for the scripts on those pages. All routes are in `routes/web.php` and
`routes/api.php`.

Requests other than GET need the session cookie and a CSRF token, sent as the
`_token` field or the `X-CSRF-TOKEN` header. Without it the response is `419`.

## JSON endpoints

### `POST /services/load-product`

Returns the next 16 products of the home page as HTML.

| Field | Rules |
| --- | --- |
| `page` | Required, 0 to 100000. Page 0 is the list already on the home page. |

```json
{ "html": "<div class=\"row isotope-grid\">...</div>" }
```

`html` is empty when there are no more products.

### `POST /admin/upload/services`

Stores an image. Requires a login. Send `multipart/form-data`.

| Field | Rules |
| --- | --- |
| `file` | Required. JPG, PNG, GIF or WebP, at most 4 MB. |

```json
{ "error": false, "url": "/storage/uploads/2026/12/23/r1MXs9e0.jpg" }
```

### Delete endpoints

All require a login and take the `id` of the item.

| Route | Deletes |
| --- | --- |
| `DELETE /admin/menus/destroy` | A category and its direct children |
| `DELETE /admin/posts/destroy` | A post and its direct children |
| `DELETE /admin/products/destroy` | A product |
| `DELETE /admin/sliders/destroy` | A slider and its uploaded image |
| `DELETE /admin/customers/destroy` | An order and its lines |

```json
{ "error": false, "message": "Successfully deleted the item" }
```

If the item does not exist the status is still `200`, with `{ "error": true }`.

### `GET /api/user`

Returns the user of a Laravel Sanctum token. The application does not issue
tokens, so this route is only a starting point for an API.

### Errors

With `Accept: application/json`, invalid input returns `422`:

```json
{
  "message": "The file must be an image.",
  "errors": { "file": ["The file must be an image."] }
}
```

A missing login returns `401`.

## Storefront pages and forms

| Route | Purpose |
| --- | --- |
| `GET /` | Home page |
| `GET /category/{id}-{slug}.html` | Category page; `?price=asc` or `?price=desc` sorts by price |
| `GET /product/{id}-{slug}.html` | Product page |
| `GET /carts` | Cart and checkout form |
| `POST /add-cart` | Add a product: `product_id`, `num-product` |
| `POST /update-cart` | Change quantities: `num_product[<product id>]`, 0 to 999; 0 removes the product |
| `POST /carts/delete/{id}` | Remove a product from the cart |
| `POST /carts` | Place the order: `name`, `phone`, `address`, `email`, optional `content` |

Forms answer with a redirect and show messages on the next page.

## Admin pages

`menus`, `posts`, `products` and `sliders` share the same routes:

| Route | Purpose |
| --- | --- |
| `GET /admin/{section}/list` | List |
| `GET`, `POST /admin/{section}/add` | Create |
| `GET`, `POST /admin/{section}/edit/{id}` | Edit |

| Route | Purpose |
| --- | --- |
| `GET /admin/users/login` | Login form |
| `POST /admin/users/login/store` | Sign in: `email`, `password`, optional `remember` |
| `POST /admin/users/logout` | Sign out |
| `GET /admin` | Dashboard |
| `GET /admin/customers` | Orders |
| `GET /admin/customers/view/{id}` | Order details |
