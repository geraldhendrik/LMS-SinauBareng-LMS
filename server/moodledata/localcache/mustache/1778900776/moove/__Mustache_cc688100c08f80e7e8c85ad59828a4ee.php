<?php

class __Mustache_cc688100c08f80e7e8c85ad59828a4ee extends Mustache_Template
{
    private $lambdaHelper;

    public function renderInternal(Mustache_Context $context, $indent = '')
    {
        $this->lambdaHelper = new Mustache_LambdaHelper($this->mustache, $context);
        $buffer = '';

        $buffer .= $indent . '<div class="d-flex flex-wrap" role="list">
';
        $value = $context->find('calculatedgrade');
        $buffer .= $this->section0024fe905266079a1e3000268f3ebb08($context, $indent, $value);
        $value = $context->find('aggregation');
        $buffer .= $this->section0f356271f94a3de061eddd2ef7a3e8f4($context, $indent, $value);
        $value = $context->find('aggregateonlygraded');
        $buffer .= $this->sectionEab797d42440f48f0d36a8b67697b20c($context, $indent, $value);
        $value = $context->find('aggregateoutcomes');
        $buffer .= $this->sectionEaa8528d631fe7fff00360a02641b657($context, $indent, $value);
        $value = $context->find('droplow');
        $buffer .= $this->sectionB34f814643b0fec35ad769bcb1d77ee4($context, $indent, $value);
        $value = $context->find('keephigh');
        $buffer .= $this->section7c583499c73dfb18982a4b491054bea5($context, $indent, $value);
        $buffer .= $indent . '</div>
';

        return $buffer;
    }

    private function section0024fe905266079a1e3000268f3ebb08(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
        <span class="badge rounded-pill bg-light text-dark" role="listitem">
            <strong>{{calculatedgrade}}</strong>
        </span>
    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '        <span class="badge rounded-pill bg-light text-dark" role="listitem">
';
                $buffer .= $indent . '            <strong>';
                $value = $this->resolveValue($context->find('calculatedgrade'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</strong>
';
                $buffer .= $indent . '        </span>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section0f356271f94a3de061eddd2ef7a3e8f4(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
        <span class="badge rounded-pill bg-light text-dark" role="listitem">
            <strong>{{aggregation}}</strong>
        </span>
    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '        <span class="badge rounded-pill bg-light text-dark" role="listitem">
';
                $buffer .= $indent . '            <strong>';
                $value = $this->resolveValue($context->find('aggregation'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</strong>
';
                $buffer .= $indent . '        </span>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section251f144472012171757ee3a3147d2c88(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'aggregateonlygraded, grades';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'aggregateonlygraded, grades';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionEab797d42440f48f0d36a8b67697b20c(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
        <span class="badge rounded-pill bg-light text-dark" role="listitem">
            <strong>{{#str}}aggregateonlygraded, grades{{/str}}</strong>
        </span>
    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '        <span class="badge rounded-pill bg-light text-dark" role="listitem">
';
                $buffer .= $indent . '            <strong>';
                $value = $context->find('str');
                $buffer .= $this->section251f144472012171757ee3a3147d2c88($context, $indent, $value);
                $buffer .= '</strong>
';
                $buffer .= $indent . '        </span>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section91e4a0a2f3e776349b89bde9b9a0b514(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'aggregateoutcomes, grades';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'aggregateoutcomes, grades';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionEaa8528d631fe7fff00360a02641b657(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
        <span class="badge rounded-pill bg-light text-dark" role="listitem">
            <strong>{{#str}}aggregateoutcomes, grades{{/str}}</strong>
        </span>
    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '        <span class="badge rounded-pill bg-light text-dark" role="listitem">
';
                $buffer .= $indent . '            <strong>';
                $value = $context->find('str');
                $buffer .= $this->section91e4a0a2f3e776349b89bde9b9a0b514($context, $indent, $value);
                $buffer .= '</strong>
';
                $buffer .= $indent . '        </span>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionDef8ec3a76fbff49dc4b8a064861a2e5(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'droplowestvalues, grades, {{droplow}}';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'droplowestvalues, grades, ';
                $value = $this->resolveValue($context->find('droplow'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionB34f814643b0fec35ad769bcb1d77ee4(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
        <span class="badge rounded-pill bg-light text-dark" role="listitem">
            <strong>{{#str}}droplowestvalues, grades, {{droplow}}{{/str}}</strong>
        </span>
    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '        <span class="badge rounded-pill bg-light text-dark" role="listitem">
';
                $buffer .= $indent . '            <strong>';
                $value = $context->find('str');
                $buffer .= $this->sectionDef8ec3a76fbff49dc4b8a064861a2e5($context, $indent, $value);
                $buffer .= '</strong>
';
                $buffer .= $indent . '        </span>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section82756555a3be43329d16f08fee67aaf9(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'keephigh, grades';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'keephigh, grades';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section7c583499c73dfb18982a4b491054bea5(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
        <span class="badge rounded-pill bg-light text-dark" role="listitem">
            <strong>{{#str}}keephigh, grades{{/str}}</strong>
        </span>
    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '        <span class="badge rounded-pill bg-light text-dark" role="listitem">
';
                $buffer .= $indent . '            <strong>';
                $value = $context->find('str');
                $buffer .= $this->section82756555a3be43329d16f08fee67aaf9($context, $indent, $value);
                $buffer .= '</strong>
';
                $buffer .= $indent . '        </span>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

}
