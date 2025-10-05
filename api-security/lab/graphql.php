<?php
// DVPS - GraphQL Lab
require_once '../../config/database.php';

if ($_SERVER['CONTENT_TYPE'] === 'application/json') {
    $input = json_decode(file_get_contents('php://input'), true);
    $query = $input['query'] ?? '';
} else {
    $query = $_POST['query'] ?? $_GET['query'] ?? '';
}

$vuln = $_GET['vuln'] ?? 'introspection';
$output = '';

// Simple GraphQL implementation for educational purposes
class GraphQLDemo {
    private $users = [
        ['id' => 1, 'username' => 'admin', 'email' => 'admin@dvps.com', 'password' => 'admin123', 'role' => 'admin'],
        ['id' => 2, 'username' => 'alice', 'email' => 'alice@dvps.com', 'password' => 'password123', 'role' => 'user'],
        ['id' => 3, 'username' => 'bob', 'email' => 'bob@dvps.com', 'password' => 'bobpass', 'role' => 'user']
    ];

    public function execute($query) {
        try {
            // Basic GraphQL parsing (simplified)
            if (strpos($query, 'introspection') !== false || strpos($query, '__schema') !== false) {
                return $this->handleIntrospection();
            }

            if (preg_match('/query\s*\{([^}]+)\}/i', $query, $matches)) {
                return $this->handleQuery($matches[1]);
            }

            if (preg_match('/mutation\s*\{([^}]+)\}/i', $query, $matches)) {
                return $this->handleMutation($matches[1]);
            }

            return ['error' => 'Invalid GraphQL query'];
        } catch (Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    private function handleIntrospection() {
        return [
            '__schema' => [
                'types' => [
                    [
                        'name' => 'User',
                        'fields' => [
                            ['name' => 'id', 'type' => ['name' => 'ID']],
                            ['name' => 'username', 'type' => ['name' => 'String']],
                            ['name' => 'email', 'type' => ['name' => 'String']],
                            ['name' => 'password', 'type' => ['name' => 'String']],
                            ['name' => 'role', 'type' => ['name' => 'String']]
                        ]
                    ],
                    [
                        'name' => 'Query',
                        'fields' => [
                            ['name' => 'users', 'type' => ['name' => 'User']],
                            ['name' => 'user', 'type' => ['name' => 'User']]
                        ]
                    ]
                ]
            ]
        ];
    }

    private function handleQuery($query) {
        $result = [];

        if (strpos($query, 'users') !== false) {
            $result['users'] = $this->users;
        }

        if (preg_match('/user\s*\(\s*id\s*:\s*(\d+)\s*\)/', $query, $matches)) {
            $id = intval($matches[1]);
            foreach ($this->users as $user) {
                if ($user['id'] === $id) {
                    $result['user'] = $user;
                    break;
                }
            }
        }

        // Field manipulation attack
        if (preg_match('/\{[^}]+\}/', $query, $fieldMatches)) {
            $fields = $fieldMatches[0];
            // In real GraphQL, this would properly resolve requested fields
        }

        return $result;
    }

    private function handleMutation($mutation) {
        $result = [];

        if (preg_match('/createUser\s*\(\s*username\s*:\s*"([^"]+)"/', $mutation, $matches)) {
            $newUser = [
                'id' => count($this->users) + 1,
                'username' => $matches[1],
                'email' => 'new@user.com',
                'password' => 'default123',
                'role' => 'user'
            ];
            $this->users[] = $newUser;
            $result['createUser'] = $newUser;
        }

        return $result;
    }
}

if ($query) {
    $graphql = new GraphQLDemo();
    $result = $graphql->execute($query);
    $output = json_encode($result, JSON_PRETTY_PRINT);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>GraphQL Lab - DVPS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../style.css">

</head>
<body>
    <div class="container">
        <h1>🕸️ GraphQL Lab</h1>
        <a href="../index.php">← Back to API Security Labs</a>

        <div class="vuln-type">
            <h3>Vulnerability Type: <?= ucfirst($vuln) ?> GraphQL</h3>
            <p>GraphQL-specific vulnerabilities and attack vectors</p>
        </div>

        <div>
            <a href="?vuln=introspection">Introspection</a> |
            <a href="?vuln=injection">SQL Injection</a> |
            <a href="?vuln=dos">DoS</a> |
            <a href="?vuln=field">Field Manipulation</a>
        </div>

        <form method="POST" id="graphqlForm">
            <input type="hidden" name="vuln" value="<?= $vuln ?>">
            <textarea name="query" class="query-box" placeholder="Enter GraphQL query"><?= htmlspecialchars($query) ?></textarea><br>
            <button type="submit">Execute Query</button>
            <button type="button" onclick="setExampleQuery()">Load Example</button>
        </form>

        <?php if ($output): ?>
            <div class="result">
                <strong>GraphQL Response:</strong><br>
                <pre><?= htmlspecialchars($output) ?></pre>
            </div>
        <?php endif; ?>

        <script>
            function setExampleQuery() {
                const examples = {
                    introspection: `{
  __schema {
    types {
      name
      fields {
        name
        type {
          name
        }
      }
    }
  }
}`,
                    injection: `query {
  users {
    id
    username
    email
    password
    role
  }
}`,
                    dos: `query {
  user1: user(id: 1) { id username email password role }
  user2: user(id: 2) { id username email password role }
  user3: user(id: 3) { id username email password role }
  # Repeat many times for DoS...
}`,
                    field: `mutation {
  createUser(username: "hacker") {
    id
    username
    role
  }
}`
                };

                const vulnType = '<?= $vuln ?>';
                document.querySelector('textarea[name="query"]').value = examples[vulnType] || examples.introspection;
            }
        </script>

        <div class="vuln-type">
            <h4>GraphQL Attack Vectors:</h4>
            <ul>
                <li><strong>Introspection Disclosure:</strong> Exposes schema and sensitive information</li>
                <li><strong>SQL Injection:</strong> Unsanitized inputs in resolvers</li>
                <li><strong>Denial of Service:</strong> Complex queries and deep nesting</li>
                <li><strong>Field Manipulation:</strong> Accessing unauthorized fields</li>
                <li><strong>Batching Attacks:</strong> Multiple queries in single request</li>
                <li><strong>Directive Overloading:</strong> Abuse of @include/@skip</li>
            </ul>

            <h4>Example Malicious Queries:</h4>
            <textarea style="width: 100%; height: 300px; font-family: monospace;">
# Introspection Attack
{
  __schema {
    types {
      name
      fields {
        name
        type {
          name
          ofType {
            name
          }
        }
      }
    }
  }
}

# Data Exposure
query {
  users {
    id
    username
    email
    password  # Sensitive field!
    role
  }
}

# DoS via Deep Query
query {
  user(id: 1) {
    id
    friends {
      id
      friends {
        id
        friends {
          id
          # Continue nesting...
        }
      }
    }
  }
}

# Batching Attack
query {
  first: user(id: 1) { email password }
  second: user(id: 2) { email password }
  third: user(id: 3) { email password }
}

# Field Duplication (Resource Intensive)
query {
  user(id: 1) {
    id
    id
    id
    username
    username
    username
    # Repeat fields many times
  }
}
            </textarea>
        </div>
    </div>
</body>
</html>
