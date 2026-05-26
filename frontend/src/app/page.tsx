"use client";

/* eslint-disable react-hooks/exhaustive-deps, react-hooks/set-state-in-effect */

import { FormEvent, useEffect, useMemo, useState } from "react";

type User = {
  id: number;
  name: string;
  email: string;
  role: string;
};

type Task = {
  id: number;
  title: string;
  description: string | null;
  status: "todo" | "in_progress" | "review" | "done";
  priority: "low" | "medium" | "high" | "urgent";
  assigned_user_id: number | null;
  due_date: string | null;
  assigned_user?: User | null;
  creator?: User | null;
};

type TaskComment = {
  id: number;
  comment: string;
  user?: User;
};

const apiBaseUrl = process.env.NEXT_PUBLIC_API_URL ?? "http://localhost:8000/api";

const blankTask = {
  title: "",
  description: "",
  status: "todo",
  priority: "medium",
  assigned_user_id: "",
  due_date: "",
};

export default function TaskDashboard() {
  const [token, setToken] = useState<string | null>(null);
  const [currentUser, setCurrentUser] = useState<User | null>(null);
  const [tasks, setTasks] = useState<Task[]>([]);
  const [selectedTask, setSelectedTask] = useState<Task | null>(null);
  const [taskDraft, setTaskDraft] = useState(blankTask);
  const [comments, setComments] = useState<TaskComment[]>([]);
  const [commentDraft, setCommentDraft] = useState("");
  const [searchText, setSearchText] = useState("");
  const [statusFilter, setStatusFilter] = useState("");
  const [notice, setNotice] = useState("");

  const apiHeaders = useMemo(() => {
    const headers: Record<string, string> = { "Content-Type": "application/json" };
    if (token) headers.Authorization = `Bearer ${token}`;
    return headers;
  }, [token]);

  async function apiRequest<T>(path: string, options: RequestInit = {}): Promise<T> {
    const isFormData = options.body instanceof FormData;
    const response = await fetch(`${apiBaseUrl}${path}`, {
      ...options,
      headers: {
        ...(isFormData ? {} : apiHeaders),
        ...(token ? { Authorization: `Bearer ${token}` } : {}),
        ...(options.headers ?? {}),
      },
    });

    if (!response.ok) {
      const errorPayload = await response.json().catch(() => ({ message: "Request failed" }));
      throw new Error(errorPayload.message ?? "Request failed");
    }

    return response.json().catch(() => ({}));
  }

  function showNotice(message: string) {
    setNotice(message);
    window.setTimeout(() => setNotice(""), 2800);
  }

  async function handleLogin(event: FormEvent<HTMLFormElement>) {
    event.preventDefault();
    const form = new FormData(event.currentTarget);
    const payload = await apiRequest<{ token: string; user: User }>("/auth/login", {
      method: "POST",
      body: JSON.stringify({
        email: form.get("email"),
        password: form.get("password"),
      }),
    });

    localStorage.setItem("task_platform_token", payload.token);
    setToken(payload.token);
    setCurrentUser(payload.user);
    showNotice("Logged in");
  }

  async function loadCurrentUser(savedToken: string) {
    const response = await fetch(`${apiBaseUrl}/auth/me`, {
      headers: { Authorization: `Bearer ${savedToken}` },
    });
    if (!response.ok) {
      localStorage.removeItem("task_platform_token");
      return;
    }

    const payload = await response.json();
    setToken(savedToken);
    setCurrentUser(payload.user);
  }

  async function loadTasks() {
    if (!token) return;

    const params = new URLSearchParams({
      page: "1",
      per_page: "30",
      sort_by: "created_at",
      sort_direction: "desc",
    });
    if (searchText.trim()) params.set("search", searchText.trim());
    if (statusFilter) params.set("status", statusFilter);

    const payload = await apiRequest<{ data: Task[] }>(`/tasks?${params.toString()}`);
    setTasks(payload.data);
  }

  function pickTask(task: Task) {
    setSelectedTask(task);
    setTaskDraft({
      title: task.title,
      description: task.description ?? "",
      status: task.status,
      priority: task.priority,
      assigned_user_id: task.assigned_user_id ? String(task.assigned_user_id) : "",
      due_date: task.due_date ?? "",
    });
    loadComments(task.id).catch((error) => showNotice(error.message));
  }

  function startNewTask() {
    setSelectedTask(null);
    setTaskDraft(blankTask);
    setComments([]);
  }

  async function saveTask(event: FormEvent) {
    event.preventDefault();
    const payload = {
      ...taskDraft,
      assigned_user_id: taskDraft.assigned_user_id ? Number(taskDraft.assigned_user_id) : null,
      due_date: taskDraft.due_date || null,
    };

    if (selectedTask) {
      await apiRequest(`/tasks/${selectedTask.id}`, { method: "PUT", body: JSON.stringify(payload) });
      showNotice("Task updated");
    } else {
      await apiRequest("/tasks", { method: "POST", body: JSON.stringify(payload) });
      showNotice("Task created");
    }

    await loadTasks();
    startNewTask();
  }

  async function deleteTask() {
    if (!selectedTask) return;
    await apiRequest(`/tasks/${selectedTask.id}`, { method: "DELETE" });
    showNotice("Task deleted");
    await loadTasks();
    startNewTask();
  }

  async function uploadAttachment(file: File) {
    if (!selectedTask) {
      showNotice("Select or save a task first");
      return;
    }

    const form = new FormData();
    form.append("attachment", file);
    await apiRequest(`/tasks/${selectedTask.id}/attachments`, { method: "POST", body: form });
    showNotice("Attachment uploaded");
  }

  async function loadComments(taskId: number) {
    const payload = await apiRequest<{ data: TaskComment[] }>(`/tasks/${taskId}/comments`);
    setComments(payload.data);
  }

  async function sendComment() {
    if (!selectedTask || !commentDraft.trim()) return;
    await apiRequest(`/tasks/${selectedTask.id}/comments`, {
      method: "POST",
      body: JSON.stringify({ comment: commentDraft.trim() }),
    });
    setCommentDraft("");
    await loadComments(selectedTask.id);
  }

  function logout() {
    localStorage.removeItem("task_platform_token");
    setToken(null);
    setCurrentUser(null);
    setTasks([]);
    startNewTask();
  }

  useEffect(() => {
    const savedToken = localStorage.getItem("task_platform_token");
    if (savedToken) {
      loadCurrentUser(savedToken).catch(() => localStorage.removeItem("task_platform_token"));
    }
  }, []);

  useEffect(() => {
    loadTasks().catch((error) => showNotice(error.message));
  }, [token, searchText, statusFilter]);

  useEffect(() => {
    if (!token) return;

    const stream = new EventSource(`${apiBaseUrl}/events`);
    const refreshTasks = () => {
      loadTasks().catch((error) => showNotice(error.message));
      if (selectedTask) {
        loadComments(selectedTask.id).catch((error) => showNotice(error.message));
      }
    };

    ["task.created", "task.updated", "task.deleted", "comment.created", "attachment.created"].forEach((eventName) => {
      stream.addEventListener(eventName, refreshTasks);
    });

    return () => stream.close();
  }, [token, selectedTask?.id]);

  if (!token) {
    return (
      <main className="login-page">
        <form className="login-form" onSubmit={handleLogin}>
          <h1>Task Management</h1>
          <label>
            Email
            <input name="email" type="email" defaultValue="admin@example.com" required />
          </label>
          <label>
            Password
            <input name="password" type="password" defaultValue="password" required />
          </label>
          <button type="submit">Login</button>
        </form>
        {notice && <div className="toast">{notice}</div>}
      </main>
    );
  }

  return (
    <main className="workspace">
      <aside className="sidebar">
        <div>
          <h1>Tasks</h1>
          <p>{currentUser ? `${currentUser.name} - ${currentUser.role}` : "Loading user"}</p>
        </div>
        <button type="button" onClick={logout}>Logout</button>
      </aside>

      <section className="task-board">
        <div className="toolbar">
          <input value={searchText} onChange={(event) => setSearchText(event.target.value)} placeholder="Search tasks" />
          <select value={statusFilter} onChange={(event) => setStatusFilter(event.target.value)}>
            <option value="">All statuses</option>
            <option value="todo">Todo</option>
            <option value="in_progress">In progress</option>
            <option value="review">Review</option>
            <option value="done">Done</option>
          </select>
          <button type="button" onClick={startNewTask}>New task</button>
        </div>

        <div className="content-grid">
          <div className="task-list">
            {tasks.length === 0 && <div className="empty-state">No tasks found.</div>}
            {tasks.map((task) => (
              <button
                className={`task-card ${selectedTask?.id === task.id ? "is-selected" : ""}`}
                key={task.id}
                type="button"
                onClick={() => pickTask(task)}
              >
                <strong>{task.title}</strong>
                <span>{task.status.replace("_", " ")} - {task.priority}</span>
                <small>{task.assigned_user?.name ?? "Unassigned"}</small>
              </button>
            ))}
          </div>

          <form className="task-detail" onSubmit={saveTask}>
            <h2>{selectedTask ? `Edit task #${selectedTask.id}` : "Create task"}</h2>
            <label>
              Title
              <input value={taskDraft.title} onChange={(event) => setTaskDraft({ ...taskDraft, title: event.target.value })} required />
            </label>
            <label>
              Description
              <textarea value={taskDraft.description} onChange={(event) => setTaskDraft({ ...taskDraft, description: event.target.value })} rows={5} />
            </label>
            <div className="field-row">
              <label>
                Status
                <select value={taskDraft.status} onChange={(event) => setTaskDraft({ ...taskDraft, status: event.target.value as Task["status"] })}>
                  <option value="todo">Todo</option>
                  <option value="in_progress">In progress</option>
                  <option value="review">Review</option>
                  <option value="done">Done</option>
                </select>
              </label>
              <label>
                Priority
                <select value={taskDraft.priority} onChange={(event) => setTaskDraft({ ...taskDraft, priority: event.target.value as Task["priority"] })}>
                  <option value="low">Low</option>
                  <option value="medium">Medium</option>
                  <option value="high">High</option>
                  <option value="urgent">Urgent</option>
                </select>
              </label>
            </div>
            <label>
              Assigned user id
              <input value={taskDraft.assigned_user_id} onChange={(event) => setTaskDraft({ ...taskDraft, assigned_user_id: event.target.value })} type="number" min="1" />
            </label>
            <label>
              Due date
              <input value={taskDraft.due_date} onChange={(event) => setTaskDraft({ ...taskDraft, due_date: event.target.value })} type="date" />
            </label>
            <div className="button-row">
              <button type="submit">Save task</button>
              <button className="danger-button" type="button" onClick={deleteTask} disabled={!selectedTask}>Delete</button>
            </div>

            <label className="upload-box">
              <strong>Drop or choose attachment</strong>
              <span>Images, documents, MP4, and WebM up to 50MB</span>
              <input type="file" onChange={(event) => event.target.files?.[0] && uploadAttachment(event.target.files[0])} />
            </label>

            <section className="comments">
              <h3>Comments</h3>
              {comments.map((comment) => (
                <div className="comment" key={comment.id}>
                  <strong>{comment.user?.name ?? "User"}</strong>
                  <span>{comment.comment}</span>
                </div>
              ))}
              <div className="comment-form">
                <input value={commentDraft} onChange={(event) => setCommentDraft(event.target.value)} placeholder="Write a comment" />
                <button type="button" onClick={sendComment}>Send</button>
              </div>
            </section>
          </form>
        </div>
      </section>

      {notice && <div className="toast">{notice}</div>}
    </main>
  );
}
