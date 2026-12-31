#!/bin/bash

URL="http://localhost:8000/articles/25/comments"
NUM_REQUESTS=100
CSRF_TOKEN="smDj0QeOvDKucPgrsFQeVI4t3H2P5gqVKNOab8XM"
SESSION_COOKIE="laravel_session=eyJpdiI6InJPVHU0RnE3bllxZ0VweERIUlRtb1E9PSIsInZhbHVlIjoiUDZFc2xRSFA2VXhRSXZQVmJ2RyttcFFMUGU3UE84b2N5c00xWHI1Y2xQc1F1Z0RuR2xuK0FSQVRLZDNsa3ZjQ3NNdnRuZ1BsUG1mV3dlQkgvWFlaclFDWEJzaVhSSy9wdWNJR0hDZHBibmNEcTZHR0I4ZjB1dTNoRTJWK1VyUHMiLCJtYWMiOiJjMjkyNGViNjdjYzkwOTEzMDRlZWZiYzllZDUzODc2NzcwZmI0YTlkMzY3OWVkZGRhNGY5MDg0ZmUxZWIwZjUwIiwidGFnIjoiIn0%3D"


send_comment(){
    local comment_number=$1
    curl -s -H "Cookie: $SESSION_COOKIE" -X POST -d "content= commento casuale $1&_token=$CSRF_TOKEN" "$URL"
}

for ((i=1; i<=NUM_REQUESTS; i++))
do
    send_comment $i
    if [$((i % 5))-eq 0]; then
        "sleep 60"
    fi
    echo "Comment $i sent"
done
