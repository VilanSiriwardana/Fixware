CREATE TABLE "roles" (
  "id" bigint PRIMARY KEY,
  "name" varchar UNIQUE,
  "description" text,
  "created_at" timestamp,
  "updated_at" timestamp
);

CREATE TABLE "users" (
  "id" bigint PRIMARY KEY,
  "name" varchar,
  "email" varchar UNIQUE,
  "password" text,
  "role_id" bigint,
  "is_active" boolean,
  "created_by" bigint,
  "last_login_at" timestamp,
  "created_at" timestamp,
  "updated_at" timestamp
);

CREATE TABLE "cupboards" (
  "id" bigint PRIMARY KEY,
  "name" varchar UNIQUE,
  "location" varchar,
  "description" text,
  "created_at" timestamp,
  "updated_at" timestamp
);

CREATE TABLE "places" (
  "id" bigint PRIMARY KEY,
  "cupboard_id" bigint,
  "name" varchar,
  "code" varchar,
  "description" text,
  "created_at" timestamp,
  "updated_at" timestamp
);

CREATE TABLE "items" (
  "id" bigint PRIMARY KEY,
  "name" varchar,
  "code" varchar UNIQUE,
  "description" text,
  "quantity" int,
  "min_quantity" int,
  "serial_number" varchar,
  "image_url" text,
  "place_id" bigint,
  "status" varchar,
  "created_by" bigint,
  "created_at" timestamp,
  "updated_at" timestamp
);

CREATE TABLE "borrow_records" (
  "id" bigint PRIMARY KEY,
  "item_id" bigint,
  "borrower_name" varchar,
  "borrower_contact" varchar,
  "quantity" int,
  "borrowed_at" timestamp,
  "expected_return_at" timestamp,
  "returned_at" timestamp,
  "status" varchar,
  "created_by" bigint,
  "created_at" timestamp,
  "updated_at" timestamp
);

CREATE TABLE "audit_logs" (
  "id" bigint PRIMARY KEY,
  "user_id" bigint,
  "action" varchar,
  "entity_type" varchar,
  "entity_id" bigint,
  "old_value" jsonb,
  "new_value" jsonb,
  "ip_address" varchar,
  "created_at" timestamp
);

ALTER TABLE "users" ADD FOREIGN KEY ("role_id") REFERENCES "roles" ("id") DEFERRABLE INITIALLY IMMEDIATE;

ALTER TABLE "users" ADD FOREIGN KEY ("created_by") REFERENCES "users" ("id") DEFERRABLE INITIALLY IMMEDIATE;

ALTER TABLE "places" ADD FOREIGN KEY ("cupboard_id") REFERENCES "cupboards" ("id") DEFERRABLE INITIALLY IMMEDIATE;

ALTER TABLE "items" ADD FOREIGN KEY ("place_id") REFERENCES "places" ("id") DEFERRABLE INITIALLY IMMEDIATE;

ALTER TABLE "items" ADD FOREIGN KEY ("created_by") REFERENCES "users" ("id") DEFERRABLE INITIALLY IMMEDIATE;

ALTER TABLE "borrow_records" ADD FOREIGN KEY ("item_id") REFERENCES "items" ("id") DEFERRABLE INITIALLY IMMEDIATE;

ALTER TABLE "borrow_records" ADD FOREIGN KEY ("created_by") REFERENCES "users" ("id") DEFERRABLE INITIALLY IMMEDIATE;

ALTER TABLE "audit_logs" ADD FOREIGN KEY ("user_id") REFERENCES "users" ("id") DEFERRABLE INITIALLY IMMEDIATE;
