# Shell CRUD

A lightweight PHP command-line CRUD application with file-based storage and queue processing.

## Features

- **CLI-based Product Management**: Create, update, and delete products via command-line scripts
- **File-based Storage**: XML-based persistence without database dependencies
- **Queue System**: Background job processing with a simple file-based queue
- **Attribute-driven Models**: Clean model definitions using PHP 8.1+ attributes
- **PHPUnit Tests**: Unit tests for core functionality

## Requirements

- PHP ^8.1
- Composer

## Installation

```bash
composer install
```

## Usage

### Run the Application

```bash
php run.php
```

### Run individual scripts

#### Create a Product

```bash
php cli/product_create.php <id> <name> <price>
```

#### Update a Product

```bash
php cli/product_update.php <id> <name> <price>
```

#### Delete a Product

```bash
php cli/product_delete.php <id>
```

#### Run Queue Worker

```bash
php cli/queue_worker.php
```

## Testing

```bash
composer test
```
