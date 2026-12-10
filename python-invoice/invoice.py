"""Compute invoice totals in integer cents from a JSON array."""
import json
import sys

LABEL = 'total_cents'


def total(rows):
    if not isinstance(rows, list):
        raise ValueError("Expected a JSON array")
    subtotal = 0
    for row in rows:
        if set(row) != {"quantity", "unit_cents"}:
            raise ValueError("Expected quantity and unit_cents")
        quantity, cents = row["quantity"], row["unit_cents"]
        if type(quantity) is not int or type(cents) is not int or min(quantity, cents) < 0:
            raise ValueError("Expected non-negative integers")
        subtotal += quantity * cents
    return {LABEL: subtotal}


if __name__ == "__main__":
    try:
        print(json.dumps(total(json.load(sys.stdin))))
    except (ValueError, TypeError):
        sys.exit("Invalid invoice input")
