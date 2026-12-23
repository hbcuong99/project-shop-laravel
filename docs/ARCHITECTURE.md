# Architecture

The shop is a server-rendered Laravel application. Blade views produce the
pages, and a little jQuery handles "Load more", deleting rows and uploads.
There is no front-end build step.

## Request flow

```mermaid
flowchart LR
    Browser --> Routes[routes/web.php]
    Routes --> Requests[Form requests<br>validation]
    Requests --> Controllers
    Controllers --> Services
    Services --> Models[Eloquent models] --> DB[(MySQL)]
    Services --> Session[(Session cart)]
    Services --> Job[SendMail job] --> Mail[OrderPlaced e-mail]
    Controllers --> Views[Blade views]
```

- **Controllers** receive the request and choose the view or redirect.
- **Form requests** validate the input. Services only receive validated data.
- **Services** hold the queries and rules.
- **View composers** give the header its menu and the mini cart its products
  on every shop page.

## Directories

| Path | Content |
| --- | --- |
| `app/Http/Controllers` | Storefront; admin area in `Admin/` |
| `app/Http/Requests` | Validation rules |
| `app/Http/Services` | Business logic |
| `app/Http/View/Composers` | Data for the header and mini cart |
| `app/Helpers/Helper.php` | HTML for the menu, admin trees and prices |
| `app/Console/Commands` | `shop:create-admin` |
| `resources/views` | Storefront views; admin views in `admin/` |
| `public/template` | Storefront theme; AdminLTE in `admin/` |
| `AdminLTE-3.2.0`, `khkzuztggmlehaea` | Original template downloads, not used at runtime |

## Data model

```mermaid
erDiagram
    MENUS ||--o{ MENUS : "parent_id"
    MENUS ||--o{ PRODUCTS : "menu_id"
    POSTS ||--o{ POSTS : "parent_id"
    CUSTOMERS ||--|{ CARTS : "customer_id"
    PRODUCTS ||--o{ CARTS : "product_id"
    MENUS {
        string name
        int parent_id "0 = top level"
        int active
    }
    PRODUCTS {
        string name
        int menu_id "0 = no category"
        int price "0 = contact us"
        int price_sale "0 = no sale"
        string thumb
        int active
    }
    CUSTOMERS {
        string name
        string phone
        string address
        string email
        text content "note"
    }
    CARTS {
        int customer_id
        int product_id
        int pty "quantity"
        int price "at the time of the order"
    }
```

Some names differ from what they hold:

- A **customer** row is one order. Someone who orders twice has two rows.
- A **carts** row is an order line. The open cart is only in the session.
- `menus` are product categories.
- `pty` is the quantity.

Only `carts.customer_id` is a foreign key in the database: deleting an order
deletes its lines. The other relations are plain numbers, so a category or
product can be missing, and the views allow for that.

`sliders` holds the home page slides and `users` the admins.

## Cart and checkout

1. The session keeps `carts` as `[product id => quantity]`.
2. Prices are always read from the database, never from the browser.
3. At checkout, `CartService::addCart()` saves the customer and the lines in
   one transaction, with the price of that moment.
4. After the transaction, the cart is emptied and `SendMail` is dispatched. A
   mail problem is logged and does not affect the order.

## Security

- Every `/admin` page except the login requires a session. Every user is an
  admin; there are no roles.
- Login is limited to five attempts per minute for each e-mail and IP address.
- All changes use POST or DELETE with CSRF protection.
- Uploads must be images of at most 4 MB and get a generated name.
- Names are escaped in all views. The detailed product description is printed
  as HTML on purpose, so only give trusted people an admin account.

## Tests

`tests/Feature` covers the shop, cart, login and admin area through HTTP, and
`tests/Unit` covers the HTML helper.
