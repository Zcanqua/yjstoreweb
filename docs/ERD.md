# ERD YJ Store

```mermaid
erDiagram
    USERS ||--o{ ORDERS : membuat
    USERS ||--o{ TOP_UPS : mengisi
    USERS ||--o{ BALANCE_ADJUSTMENTS : memiliki
    USERS ||--o{ USER_VOUCHERS : menukarkan
    USERS ||--o{ CHAT_CONVERSATIONS : memiliki
    USERS ||--o{ CHAT_MESSAGES : mengirim
    USERS ||--o{ FORUM_MESSAGES : mengirim
    USERS ||--o{ PASSWORD_RESET_OTPS : meminta
    ORDERS ||--o| USER_VOUCHERS : menggunakan
    GAMES ||--o{ PRODUCTS : menyediakan
    CHAT_CONVERSATIONS ||--o{ CHAT_MESSAGES : berisi
    GAMES ||--o{ FORUM_MESSAGES : memiliki

    USERS {
        bigint id PK
        string username UK
        string email UK
        string password
        string role
        integer balance
        integer points
        boolean is_banned
        string transaction_pin_hash
    }
    ORDERS {
        bigint id PK
        bigint user_id FK
        string order_number UK
        string game_name
        string product_name
        integer subtotal
        string status
        string payment_reference
    }
    TOP_UPS {
        bigint id PK
        bigint user_id FK
        integer amount
        string status
        string payment_reference
    }
    GAMES {
        bigint id PK
        string slug UK
        string name UK
        boolean is_active
    }
    PRODUCTS {
        bigint id PK
        string game_name
        string product_name
        integer price
        boolean is_active
    }
    BALANCE_ADJUSTMENTS {
        bigint id PK
        bigint user_id FK
        string type
        integer amount
    }
    USER_VOUCHERS {
        bigint id PK
        bigint user_id FK
        bigint order_id FK
        string code UK
        integer discount_amount
    }
    CHAT_CONVERSATIONS {
        bigint id PK
        bigint user_id FK
        string status
    }
    CHAT_MESSAGES {
        bigint id PK
        bigint chat_conversation_id FK
        bigint sender_id FK
        string sender_type
        text body
    }
    FORUM_MESSAGES {
        bigint id PK
        bigint user_id FK
        bigint game_id FK
        text body
    }
```
