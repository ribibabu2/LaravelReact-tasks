import React, { useEffect, useState } from 'react';

function TaskList() {
  const [tasks, setTasks] = useState([]);
  const [loading, setLoading] = useState(true);

  const token = localStorage.getItem('token') || '1|xV6kQ4NeaYyXPpmdmb7sdKAmxpTHqnUvWR6r6ykNbbf53722';

  useEffect(() => {
    if (!token) {
      console.error('No token found. Please log in first.');
      setLoading(false);
      return;
    }

    fetch('http://127.0.0.1:8000/api/tasks', {
      method: 'GET',
      headers: {
        'Authorization': `Bearer ${token}`,
        'Accept': 'application/json',
      },
    })
      .then((res) => {
        if (!res.ok) {
          throw new Error(`HTTP error! Status: ${res.status}`);
        }
        return res.json();
      })
      .then((data) => {
        setTasks(data);
        setLoading(false);
      })
      .catch((err) => {
        console.error('Error fetching tasks:', err);
        setLoading(false);
      });
  }, [token]);

  if (loading) {
    return <div>Loading tasks...</div>;
  }

  return (
    <div>
      <h2>Task List</h2>
      {tasks.length === 0 ? (
        <p>No tasks found.</p>
      ) : (
        <ul>
          {tasks.map((task) => (
            <li key={task.id}>
              {task.title} {task.completed ? '(Completed)' : '(Pending)'}
            </li>
          ))}
        </ul>
      )}
    </div>
  );
}

export default TaskList;
