# Python Invoice

Internal K&A Digital demonstration with fictional inputs.

Requires Python 3. Run python3 invoice.py and provide a JSON array on standard input. Amounts use integer cents. See the included program docstring and sample command.

```sh
printf '%s\n' '[{"quantity":3,"unit_cents":149}]' | python3 invoice.py
# {"total_cents": 447}
```
