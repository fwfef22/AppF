<?php
namespace App\Controller;

use App\Model\Task;
use App\Service\Templating;
use App\Service\Router;

class TaskController
{
    public function indexAction(Templating $templating, Router $router): string
    {
        $tasks = Task::findAll();

        $html = '<h1>Tasks</h1>';
        $html .= '<p>Found ' . count($tasks) . ' tasks</p>';

        if (!empty($tasks)) {
            $html .= '<table border="1" style="border-collapse: collapse; width: 100%;">';
            $html .= '<tr style="background-color: #f2f2f2;">';
            $html .= '<th style="padding: 8px; border: 1px solid #ddd;">ID</th>';
            $html .= '<th style="padding: 8px; border: 1px solid #ddd;">Title</th>';
            $html .= '<th style="padding: 8px; border: 1px solid #ddd;">Status</th>';
            $html .= '<th style="padding: 8px; border: 1px solid #ddd;">Actions</th>';
            $html .= '</tr>';

            foreach ($tasks as $task) {
                $html .= '<tr>';
                $html .= '<td style="padding: 8px; border: 1px solid #ddd;">' . $task->getId() . '</td>';
                $html .= '<td style="padding: 8px; border: 1px solid #ddd;">' . htmlspecialchars($task->getTitle()) . '</td>';
                $html .= '<td style="padding: 8px; border: 1px solid #ddd;">' . htmlspecialchars($task->getStatus()) . '</td>';
                $html .= '<td style="padding: 8px; border: 1px solid #ddd;">';
                $html .= '<a href="?action=task-show&id=' . $task->getId() . '">Show</a> | ';
                $html .= '<a href="?action=task-edit&id=' . $task->getId() . '">Edit</a> | ';
                $html .= '<a href="?action=task-delete&id=' . $task->getId() . '" onclick="return confirm(\'Delete task?\')">Delete</a>';
                $html .= '</td>';
                $html .= '</tr>';
            }

            $html .= '</table>';
        }

        $html .= '<p><a href="?action=task-create" style="display: inline-block; margin-top: 20px; padding: 10px; background: #4CAF50; color: white; text-decoration: none;">Create New Task</a></p>';

        return $html;
    }

    public function showAction(int $id, Templating $templating, Router $router): string
    {
        $task = Task::find($id);

        if (!$task) {
            return '<h1>Task not found</h1><p><a href="?action=task-index">Back to list</a></p>';
        }

        $html = '<h1>Task Details</h1>';
        $html .= '<div style="border: 1px solid #ddd; padding: 20px; margin: 20px 0;">';
        $html .= '<p><strong>ID:</strong> ' . $task->getId() . '</p>';
        $html .= '<p><strong>Title:</strong> ' . htmlspecialchars($task->getTitle()) . '</p>';
        $html .= '<p><strong>Status:</strong> ' . htmlspecialchars($task->getStatus()) . '</p>';
        $html .= '<p><strong>Description:</strong><br>' . nl2br(htmlspecialchars($task->getDescription())) . '</p>';
        $html .= '</div>';

        $html .= '<p>';
        $html .= '<a href="?action=task-index">Back to list</a> | ';
        $html .= '<a href="?action=task-edit&id=' . $task->getId() . '">Edit</a> | ';
        $html .= '<a href="?action=task-delete&id=' . $task->getId() . '" onclick="return confirm(\'Delete task?\')">Delete</a>';
        $html .= '</p>';

        return $html;
    }

    public function createAction(?array $requestTask, Templating $templating, Router $router): string
    {
        $html = '<h1>Create New Task</h1>';
        $html .= '<form method="post" action="?action=task-create" style="max-width: 500px; margin: 20px 0;">';
        $html .= '<div style="margin-bottom: 15px;">';
        $html .= '<label style="display: block; margin-bottom: 5px;"><strong>Title:</strong></label>';
        $html .= '<input type="text" name="task[title]" style="width: 100%; padding: 8px; border: 1px solid #ddd;">';
        $html .= '</div>';

        $html .= '<div style="margin-bottom: 15px;">';
        $html .= '<label style="display: block; margin-bottom: 5px;"><strong>Description:</strong></label>';
        $html .= '<textarea name="task[description]" style="width: 100%; padding: 8px; border: 1px solid #ddd; height: 100px;"></textarea>';
        $html .= '</div>';

        $html .= '<div style="margin-bottom: 15px;">';
        $html .= '<label style="display: block; margin-bottom: 5px;"><strong>Status:</strong></label>';
        $html .= '<select name="task[status]" style="width: 100%; padding: 8px; border: 1px solid #ddd;">';
        $html .= '<option value="new">New</option>';
        $html .= '<option value="in progress">In Progress</option>';
        $html .= '<option value="done">Done</option>';
        $html .= '</select>';
        $html .= '</div>';

        $html .= '<div>';
        $html .= '<input type="submit" value="Create Task" style="padding: 10px 20px; background: #4CAF50; color: white; border: none; cursor: pointer;">';
        $html .= ' <a href="?action=task-index" style="margin-left: 10px; padding: 10px; background: #ccc; color: black; text-decoration: none;">Cancel</a>';
        $html .= '</div>';
        $html .= '</form>';

        return $html;
    }

    public function editAction(int $id, ?array $requestTask, Templating $templating, Router $router): string
    {
        $task = Task::find($id);

        if (!$task) {
            return '<h1>Task not found</h1><p><a href="?action=task-index">Back to list</a></p>';
        }

        $html = '<h1>Edit Task</h1>';
        $html .= '<form method="post" action="?action=task-edit&id=' . $id . '" style="max-width: 500px; margin: 20px 0;">';
        $html .= '<div style="margin-bottom: 15px;">';
        $html .= '<label style="display: block; margin-bottom: 5px;"><strong>Title:</strong></label>';
        $html .= '<input type="text" name="task[title]" value="' . htmlspecialchars($task->getTitle()) . '" style="width: 100%; padding: 8px; border: 1px solid #ddd;">';
        $html .= '</div>';

        $html .= '<div style="margin-bottom: 15px;">';
        $html .= '<label style="display: block; margin-bottom: 5px;"><strong>Description:</strong></label>';
        $html .= '<textarea name="task[description]" style="width: 100%; padding: 8px; border: 1px solid #ddd; height: 100px;">' . htmlspecialchars($task->getDescription()) . '</textarea>';
        $html .= '</div>';

        $html .= '<div style="margin-bottom: 15px;">';
        $html .= '<label style="display: block; margin-bottom: 5px;"><strong>Status:</strong></label>';
        $html .= '<select name="task[status]" style="width: 100%; padding: 8px; border: 1px solid #ddd;">';
        $html .= '<option value="new"' . ($task->getStatus() == 'new' ? ' selected' : '') . '>New</option>';
        $html .= '<option value="in progress"' . ($task->getStatus() == 'in progress' ? ' selected' : '') . '>In Progress</option>';
        $html .= '<option value="done"' . ($task->getStatus() == 'done' ? ' selected' : '') . '>Done</option>';
        $html .= '</select>';
        $html .= '</div>';

        $html .= '<div>';
        $html .= '<input type="submit" value="Update Task" style="padding: 10px 20px; background: #2196F3; color: white; border: none; cursor: pointer;">';
        $html .= ' <a href="?action=task-index" style="margin-left: 10px; padding: 10px; background: #ccc; color: black; text-decoration: none;">Cancel</a>';
        $html .= '</div>';
        $html .= '</form>';

        return $html;
    }

    public function deleteAction(int $id, Router $router): string
    {
        $task = Task::find($id);

        if (!$task) {
            return 'Task not found';
        }

        $task->delete();

        header('Location: ?action=task-index');
        return '';
    }
}