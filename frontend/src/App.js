import React, { useState, useEffect } from 'react';
import axios from 'axios';
import './App.css';

const API_URL = process.env.REACT_APP_API_URL || 'http://localhost:8000/api';

function App() {
  const [projects, setProjects] = useState([]);
  const [selectedProject, setSelectedProject] = useState(null);
  const [newProjectName, setNewProjectName] = useState('');
  const [newTaskTitle, setNewTaskTitle] = useState('');
  const [newTaskDifficulty, setNewTaskDifficulty] = useState('media');
  const [loading, setLoading] = useState(false);

  useEffect(() => {
    fetchProjects();
  }, []);

  const fetchProjects = async () => {
    try {
      const response = await axios.get(`${API_URL}/projects`);
      setProjects(response.data);
    } catch (error) {
      console.error('Erro ao buscar projetos:', error);
    }
  };

  const fetchProject = async (projectId) => {
    try {
      const response = await axios.get(`${API_URL}/projects/${projectId}`);
      setSelectedProject(response.data);
    } catch (error) {
      console.error('Erro ao buscar projeto:', error);
    }
  };

  const handleCreateProject = async (e) => {
    e.preventDefault();
    if (!newProjectName.trim()) return;

    setLoading(true);
    try {
      await axios.post(`${API_URL}/projects`, { name: newProjectName });
      setNewProjectName('');
      await fetchProjects();
    } catch (error) {
      console.error('Erro ao criar projeto:', error);
    } finally {
      setLoading(false);
    }
  };

  const handleCreateTask = async (e) => {
    e.preventDefault();
    if (!newTaskTitle.trim() || !selectedProject) return;

    setLoading(true);
    try {
      await axios.post(`${API_URL}/tasks`, {
        title: newTaskTitle,
        project_id: selectedProject.id,
        difficulty: newTaskDifficulty,
      });
      setNewTaskTitle('');
      setNewTaskDifficulty('media');
      await fetchProject(selectedProject.id);
      await fetchProjects();
    } catch (error) {
      console.error('Erro ao criar tarefa:', error);
    } finally {
      setLoading(false);
    }
  };

  const handleToggleTask = async (taskId) => {
    setLoading(true);
    try {
      await axios.patch(`${API_URL}/tasks/${taskId}/toggle`);
      if (selectedProject) {
        await fetchProject(selectedProject.id);
      }
      await fetchProjects();
    } catch (error) {
      console.error('Erro ao atualizar tarefa:', error);
    } finally {
      setLoading(false);
    }
  };

  const handleDeleteTask = async (taskId) => {
    if (!window.confirm('Tem certeza que deseja excluir esta tarefa?')) return;

    setLoading(true);
    try {
      await axios.delete(`${API_URL}/tasks/${taskId}`);
      if (selectedProject) {
        await fetchProject(selectedProject.id);
      }
      await fetchProjects();
    } catch (error) {
      console.error('Erro ao excluir tarefa:', error);
    } finally {
      setLoading(false);
    }
  };

  const handleSelectProject = (projectId) => {
    fetchProject(projectId);
  };

  const handleDeleteProject = async (projectId) => {
    if (!window.confirm('Tem certeza que deseja excluir este projeto? Todas as tarefas serão excluídas também.')) return;

    setLoading(true);
    try {
      await axios.delete(`${API_URL}/projects/${projectId}`);
      setSelectedProject(null);
      await fetchProjects();
    } catch (error) {
      console.error('Erro ao excluir projeto:', error);
    } finally {
      setLoading(false);
    }
  };

  const getDifficultyColor = (difficulty) => {
    switch (difficulty) {
      case 'baixa':
        return '#4caf50';
      case 'media':
        return '#ff9800';
      case 'alta':
        return '#f44336';
      default:
        return '#757575';
    }
  };

  const getDifficultyLabel = (difficulty) => {
    switch (difficulty) {
      case 'baixa':
        return 'Baixa';
      case 'media':
        return 'Média';
      case 'alta':
        return 'Alta';
      default:
        return difficulty;
    }
  };

  return (
    <div className="App">
      <header className="App-header">
        <h1>Gerenciador de Projetos</h1>
      </header>

      <div className="container">
        <div className="sidebar">
          <h2>Projetos</h2>
          
          <form onSubmit={handleCreateProject} className="form">
            <input
              type="text"
              placeholder="Nome do projeto"
              value={newProjectName}
              onChange={(e) => setNewProjectName(e.target.value)}
              disabled={loading}
            />
            <button type="submit" disabled={loading}>
              Criar
            </button>
          </form>

          <div className="project-list">
            {projects.map((project) => (
              <div
                key={project.id}
                className={`project-item ${selectedProject?.id === project.id ? 'active' : ''}`}
                onClick={() => handleSelectProject(project.id)}
              >
                <div className="project-name">{project.name}</div>
                <div className="project-progress">
                  <div className="progress-bar">
                    <div
                      className="progress-fill"
                      style={{ width: `${project.progress}%` }}
                    ></div>
                  </div>
                  <span className="progress-text">{project.progress}%</span>
                </div>
              </div>
            ))}
          </div>
        </div>

        <div className="main-content">
          {selectedProject ? (
            <>
              <div className="project-header">
                <h2>{selectedProject.name}</h2>
                <button
                  className="delete-project-button"
                  onClick={() => handleDeleteProject(selectedProject.id)}
                  disabled={loading}
                  title="Excluir projeto"
                >
                  🗑️
                </button>
              </div>
              <div className="project-progress-large">
                <div className="progress-bar-large">
                  <div
                    className="progress-fill-large"
                    style={{ width: `${selectedProject.progress}%` }}
                  ></div>
                </div>
                <span className="progress-text-large">
                  Progresso: {selectedProject.progress}%
                </span>
              </div>

              <form onSubmit={handleCreateTask} className="form">
                <input
                  type="text"
                  placeholder="Título da tarefa"
                  value={newTaskTitle}
                  onChange={(e) => setNewTaskTitle(e.target.value)}
                  disabled={loading}
                />
                <select
                  value={newTaskDifficulty}
                  onChange={(e) => setNewTaskDifficulty(e.target.value)}
                  disabled={loading}
                >
                  <option value="baixa">Baixa</option>
                  <option value="media">Média</option>
                  <option value="alta">Alta</option>
                </select>
                <button type="submit" disabled={loading}>
                  Criar Tarefa
                </button>
              </form>

              <div className="task-list">
                <h3>Tarefas</h3>
                {selectedProject.tasks && selectedProject.tasks.length > 0 ? (
                  selectedProject.tasks.map((task) => (
                    <div key={task.id} className="task-item">
                      <div className="task-content">
                        <input
                          type="checkbox"
                          checked={task.completed}
                          onChange={() => handleToggleTask(task.id)}
                          disabled={loading}
                        />
                        <span
                          className={task.completed ? 'task-completed' : ''}
                        >
                          {task.title}
                        </span>
                        <span
                          className="task-difficulty"
                          style={{
                            backgroundColor: getDifficultyColor(task.difficulty),
                          }}
                        >
                          {getDifficultyLabel(task.difficulty)}
                        </span>
                      </div>
                      <button
                        className="delete-task-button"
                        onClick={() => handleDeleteTask(task.id)}
                        disabled={loading}
                        title="Excluir tarefa"
                      >
                        🗑️
                      </button>
                    </div>
                  ))
                ) : (
                  <p className="no-tasks">Nenhuma tarefa cadastrada</p>
                )}
              </div>
            </>
          ) : (
            <div className="no-selection">
              <p>Selecione um projeto para ver suas tarefas</p>
            </div>
          )}
        </div>
      </div>
    </div>
  );
}

export default App;

