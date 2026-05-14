import os
import re

migrations_dir = r'D:\jay erp\database\migrations'
models_dir = r'D:\jay erp\app\Models'

# --- Parse Models for $fillable ---
model_fillable = {}
for f in os.listdir(models_dir):
    if not f.endswith('.php'):
        continue
    filepath = os.path.join(models_dir, f)
    with open(filepath, 'r', encoding='utf-8') as fh:
        content = fh.read()
    fillable_match = re.search(r'\$fillable\s*=\s*\[(.*?)\]', content, re.DOTALL)
    if fillable_match:
        fillable_str = fillable_match.group(1)
        columns = re.findall(r"[\"']([^\"']+)[\"']", fillable_str)
        model_name = f.replace('.php', '')
        table_match = re.search(r'protected\s+\$table\s*=\s*[\'"]([^\'"]+)[\'"]', content)
        if table_match:
            table_name = table_match.group(1)
        else:
            s1 = re.sub(r'(?<=[a-z])(?=[A-Z])', '_', model_name).lower()
            s1 = re.sub(r'(?<=[A-Z])(?=[A-Z][a-z])', '_', s1).lower()
            table_name = s1.lstrip('_')
        model_fillable[table_name] = columns

print("=== Models found with fillable ===")
for t, cols in sorted(model_fillable.items()):
    print(f"  {t}: {cols}")

# --- Parse Migrations ---
results = []

string_types = {'string', 'char'}
int_types = {'integer', 'bigInteger', 'mediumInteger', 'smallInteger', 'tinyInteger',
             'unsignedInteger', 'unsignedBigInteger', 'unsignedMediumInteger',
             'unsignedSmallInteger', 'unsignedTinyInteger'}
decimal_types = {'decimal', 'float', 'double', 'unsignedDecimal'}
text_types = {'text', 'longText', 'mediumText'}
json_types = {'json', 'jsonb'}
bool_types = {'boolean'}
ts_types = {'timestamp', 'timestampTz'}
dt_types = {'date', 'dateTime', 'dateTimeTz', 'time', 'timeTz', 'year'}
enum_types = {'enum'}

for f in sorted(os.listdir(migrations_dir)):
    if not f.endswith('.php'):
        continue
    filepath = os.path.join(migrations_dir, f)
    with open(filepath, 'r', encoding='utf-8') as fh:
        content = fh.read()

    # Find Schema::create blocks by scanning line-by-line with brace tracking
    lines = content.split('\n')
    in_create = False
    brace_depth = 0
    table_name = None

    i = 0
    while i < len(lines):
        stripped = lines[i].strip()

        # Detect start of Schema::create
        create_match = re.search(r'Schema::create\(\s*[\'"]([^\'"]+)[\'"]', stripped)
        if create_match and not in_create:
            table_name = create_match.group(1)
            in_create = True
            brace_depth = 0
            brace_depth += stripped.count('{') - stripped.count('}')
            i += 1
            continue

        if in_create:
            brace_depth += stripped.count('{') - stripped.count('}')
            if not stripped or stripped.startswith('//') or stripped.startswith('/*') or stripped.startswith('*'):
                if brace_depth <= 0:
                    in_create = False
                i += 1
                continue

            # Collect full statement (may span multiple lines)
            if re.match(r'\$table->', stripped) or stripped.lstrip().startswith('$table->') or stripped.startswith('->'):
                stmt = stripped
                j = i + 1
                while j < len(lines):
                    nxt = lines[j].strip()
                    # Check if we've reached a new statement or end of block
                    if re.match(r'\$table->', nxt) or nxt.startswith('}') or nxt.startswith('Schema::'):
                        break
                    if not nxt or nxt.startswith('//'):
                        j += 1
                        continue
                    if nxt.startswith('->'):
                        stmt += ' ' + nxt
                        if ';' in nxt:
                            j += 1
                            break
                    elif ';' in nxt:
                        stmt += ' ' + nxt
                        j += 1
                        break
                    else:
                        stmt += ' ' + nxt
                    j += 1

                # Advance i past collected lines
                i = j

                # Skip special methods
                if re.match(r'\$table->(?:timestamps|softDeletes|rememberToken|morphs|nullableMorphs)\(', stmt):
                    if brace_depth <= 0:
                        in_create = False
                    continue

                # Extract column type and name
                col_match = re.match(r'\$table->(\w+)\(', stmt)
                if col_match:
                    col_type = col_match.group(1)

                    # Skip non-column methods
                    if col_type in ('index', 'foreign', 'primary', 'unique', 'dropColumn',
                                    'dropForeign', 'dropIndex', 'dropPrimary', 'dropUnique',
                                    'renameColumn', 'engine', 'charset', 'collation', 'comment',
                                    'rememberToken', 'softDeletes', 'timestamps', 'id'):
                        if brace_depth <= 0:
                            in_create = False
                        continue

                    # Get column name
                    name_match = re.search(r"\(\s*['\"]([^'\"]+)['\"]", stmt)
                    if not name_match:
                        if brace_depth <= 0:
                            in_create = False
                        continue
                    col_name = name_match.group(1)

                    # Skip if part of index/foreign/primary
                    if '->primary' in stmt or '->unique(' in stmt or '->foreign(' in stmt:
                        if brace_depth <= 0:
                            in_create = False
                        continue

                    # Check modifiers
                    has_nullable = '->nullable(' in stmt
                    has_default = '->default(' in stmt
                    has_use_current = '->useCurrent(' in stmt

                    is_problematic = False

                    if col_type in string_types or col_type in int_types or col_type in decimal_types:
                        if not has_nullable and not has_default:
                            is_problematic = True
                    elif col_type in text_types:
                        if not has_nullable:
                            is_problematic = True
                    elif col_type in json_types:
                        if not has_nullable:
                            is_problematic = True
                    elif col_type in bool_types:
                        is_problematic = False
                    elif col_type in ts_types:
                        if not has_nullable and not has_use_current and not has_default:
                            is_problematic = True
                    elif col_type in dt_types:
                        if not has_nullable and not has_default:
                            is_problematic = True
                    elif col_type in enum_types:
                        if not has_nullable and not has_default:
                            is_problematic = True

                    if is_problematic:
                        in_fillable = 'no'
                        if table_name in model_fillable:
                            if col_name in model_fillable[table_name]:
                                in_fillable = 'yes'
                        elif table_name.endswith('s') and table_name[:-1] in model_fillable:
                            if col_name in model_fillable[table_name[:-1]]:
                                in_fillable = 'yes'
                        elif table_name + 's' in model_fillable:
                            if col_name in model_fillable[table_name + 's']:
                                in_fillable = 'yes'

                        results.append({
                            'file': f,
                            'table': table_name,
                            'column': col_name,
                            'type': col_type,
                            'fillable': in_fillable
                        })
            else:
                i += 1

            if brace_depth <= 0:
                in_create = False
        else:
            i += 1

# Print results table
results.sort(key=lambda r: (r['file'], r['table'], r['column']))

print(f"\n\n{'='*160}")
print(f"{'Migration File':<52} {'Table':<28} {'Column':<25} {'Type':<15} {'In Fillable':<12}")
print(f"{'='*160}")
for r in results:
    print(f"{r['file']:<52} {r['table']:<28} {r['column']:<25} {r['type']:<15} {r['fillable']:<12}")
print(f"{'='*160}")
print(f"\nTotal problematic columns found: {len(results)}")
