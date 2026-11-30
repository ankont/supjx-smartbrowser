<?php
namespace SuperSoft\Component\Smartbrowser\Administrator\Support;

defined('_JEXEC') or die;

/** Render Joomla's module assignment UI using its native protected view state. */
final class MenuModulesView extends \Joomla\Component\Menus\Administrator\View\Item\HtmlView
{
    public function renderModules($model, $form, $document): string
    {
        $this->setDocument($document);
        $document->getWebAssetManager()->getRegistry()->addExtensionRegistryFile('com_menus');
        $this->setModel($model, true);
        $this->setLayout('edit');
        $this->addTemplatePath(JPATH_ADMINISTRATOR . '/components/com_menus/tmpl/item');
        $this->modules = $model->getModules();
        $this->levels = $model->getViewLevels();
        $this->item = $model->getItem();
        $this->form = $form;
        $this->state = $model->getState();
        return $this->modules ? $this->loadTemplate('modules') : '';
    }
}
