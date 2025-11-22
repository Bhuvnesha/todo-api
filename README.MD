## Testing the API
# Create
POST /api/todo/create
{
  "title": "Learn PHP API",
  "description": "Practice CRUD"
}

# Response
{"message":"Todo created successfully"}

# Read
GET /api/todo/read

# Response
[{"id":3,"title":"Learn codeigniter API","description":"Practice CRUD","is_completed":0,"created_at":"2025-11-15 17:59:44"},{"id":2,"title":"Learn PHP API","description":"Practice CRUD","is_completed":0,"created_at":"2025-11-15 17:59:32"}]


# Show
GET /api/todo/show?id=1

# Response
{"id":2,"title":"Learn PHP API","description":"Practice CRUD","is_completed":0,"created_at":"2025-11-15 17:59:32"}


# Update
POST /api/todo/update
{
  "id": 1,
  "title": "Updated Title",
  "description": "Updated text",
  "is_completed": 1
}

# Response
{"message":"Todo updated"}

# Delete
POST /api/todo/delete
{
  "id": 1
}

# Response
{"message":"Todo deleted"}