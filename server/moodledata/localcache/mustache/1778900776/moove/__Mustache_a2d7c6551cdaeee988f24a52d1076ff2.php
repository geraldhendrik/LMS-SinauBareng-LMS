<?php

class __Mustache_a2d7c6551cdaeee988f24a52d1076ff2 extends Mustache_Template
{
    private $lambdaHelper;

    public function renderInternal(Mustache_Context $context, $indent = '')
    {
        $this->lambdaHelper = new Mustache_LambdaHelper($this->mustache, $context);
        $buffer = '';

        $buffer .= $indent . '
';
        $buffer .= $indent . '<p>
';
        $buffer .= $indent . '    <a class="" data-bs-toggle="collapse" href="#relationlist-';
        $value = $this->resolveValue($context->find('uniqid'), $context);
        $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
        $buffer .= '" role="button" aria-expanded="false" aria-controls="collapseExample">
';
        $buffer .= $indent . '        ';
        $value = $context->find('str');
        $buffer .= $this->section5b09fed34e9df071f1489665f625aec4($context, $indent, $value);
        $buffer .= '
';
        $buffer .= $indent . '    </a>
';
        $buffer .= $indent . '</p>
';
        $buffer .= $indent . '<div class="collapse" id="relationlist-';
        $value = $this->resolveValue($context->find('uniqid'), $context);
        $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
        $buffer .= '">
';
        $buffer .= $indent . '    <div class="card card-body">
';
        $buffer .= $indent . '        <code>
';
        $value = $context->find('relationlist');
        $buffer .= $this->section2152ccc05d753e86bd797e843eb97046($context, $indent, $value);
        $buffer .= $indent . '        </code>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '</div>
';

        return $buffer;
    }

    private function section5b09fed34e9df071f1489665f625aec4(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'showrelationlist, local_adminer';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'showrelationlist, local_adminer';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section2152ccc05d753e86bd797e843eb97046(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                <div>{{source}}.{{source_col}}={{target}}.{{target_col}}</div>
            ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                <div>';
                $value = $this->resolveValue($context->find('source'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '.';
                $value = $this->resolveValue($context->find('source_col'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '=';
                $value = $this->resolveValue($context->find('target'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '.';
                $value = $this->resolveValue($context->find('target_col'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

}
