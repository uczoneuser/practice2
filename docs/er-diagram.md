# ER-диаграмма базы данных

```mermaid
erDiagram
    ACCESS_RIGHTS ||--o{ USERS : assigns
    USERS ||--o{ ORDERS : creates
    ORDERS ||--|{ ORDER_ITEMS : contains
    BOOKS o|--o{ ORDER_ITEMS : references
    ACCESS_RIGHTS {
      int id PK
      varchar name UK
    }
    USERS {
      int id PK
      int role_id FK
      varchar username UK
      varchar full_name
      varchar email UK
      varchar phone
      varchar password_hash
      timestamp created_at
    }
    BOOKS {
      int id PK
      varchar title
      varchar author
      varchar genre
      text description
      decimal price
      varchar cover_image
      boolean featured
      timestamp created_at
    }
    ORDERS {
      int id PK
      int user_id FK
      varchar customer_name
      varchar phone
      text delivery_address
      decimal total
      enum status
      timestamp created_at
    }
    ORDER_ITEMS {
      int id PK
      int order_id FK
      int book_id FK
      varchar book_title
      int quantity
      decimal unit_price
    }
```

`order_items.book_id` допускает `NULL`: при удалении книги позиция заказа сохраняет название и цену, а внешний ключ обнуляется. При удалении заказа его позиции удаляются каскадно.
