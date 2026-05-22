import os
import sys
import json
from datetime import datetime
import xlsxwriter

def main():
    if len(sys.argv) < 3:
        print("Usage: python export_excel.py <payload_json_path> <output_xlsx_path>")
        sys.exit(1)

    json_path = sys.argv[1]
    xlsx_path = sys.argv[2]

    if not os.path.exists(json_path):
        print(f"Error: JSON payload file not found: {json_path}")
        sys.exit(1)

    with open(json_path, 'r', encoding='utf-8') as f:
        payload = json.load(f)

    title = payload.get('title', 'SIS Report')
    report_type = payload.get('report_type', 'enrollments')
    user_name = payload.get('user_name', 'Admin')
    user_role = payload.get('user_role', 'Administrator')
    data = payload.get('data', [])

    # Initialize workbook
    workbook = xlsxwriter.Workbook(xlsx_path)
    
    # Define styles/formats
    font_family = "Segoe UI"
    
    title_format = workbook.add_format({
        'font_name': font_family,
        'font_size': 16,
        'bold': True,
        'font_color': '#1E3A8A', # Deep Navy Blue
        'align': 'left',
        'valign': 'vcenter'
    })
    
    subtitle_format = workbook.add_format({
        'font_name': font_family,
        'font_size': 11,
        'italic': True,
        'font_color': '#4B5563', # Gray-600
        'align': 'left',
        'valign': 'vcenter'
    })

    meta_format = workbook.add_format({
        'font_name': font_family,
        'font_size': 9,
        'font_color': '#9CA3AF', # Gray-400
        'align': 'left',
        'valign': 'vcenter'
    })

    header_format = workbook.add_format({
        'font_name': font_family,
        'font_size': 11,
        'bold': True,
        'font_color': '#FFFFFF',
        'bg_color': '#1E3A8A', # Deep Navy Blue
        'align': 'left',
        'valign': 'vcenter',
        'border': 1,
        'border_color': '#CBD5E1' # Light Slate Border
    })

    cell_left_even = workbook.add_format({
        'font_name': font_family,
        'font_size': 10,
        'align': 'left',
        'valign': 'vcenter',
        'border': 1,
        'border_color': '#E2E8F0',
        'bg_color': '#FFFFFF'
    })

    cell_left_odd = workbook.add_format({
        'font_name': font_family,
        'font_size': 10,
        'align': 'left',
        'valign': 'vcenter',
        'border': 1,
        'border_color': '#E2E8F0',
        'bg_color': '#F8FAFC' # Light Slate/Zebra background
    })

    cell_center_even = workbook.add_format({
        'font_name': font_family,
        'font_size': 10,
        'align': 'center',
        'valign': 'vcenter',
        'border': 1,
        'border_color': '#E2E8F0',
        'bg_color': '#FFFFFF'
    })

    cell_center_odd = workbook.add_format({
        'font_name': font_family,
        'font_size': 10,
        'align': 'center',
        'valign': 'vcenter',
        'border': 1,
        'border_color': '#E2E8F0',
        'bg_color': '#F8FAFC'
    })

    cell_currency_even = workbook.add_format({
        'font_name': font_family,
        'font_size': 10,
        'align': 'right',
        'valign': 'vcenter',
        'border': 1,
        'border_color': '#E2E8F0',
        'bg_color': '#FFFFFF',
        'num_format': '₱#,##0.00'
    })

    cell_currency_odd = workbook.add_format({
        'font_name': font_family,
        'font_size': 10,
        'align': 'right',
        'valign': 'vcenter',
        'border': 1,
        'border_color': '#E2E8F0',
        'bg_color': '#F8FAFC',
        'num_format': '₱#,##0.00'
    })

    sig_label_format = workbook.add_format({
        'font_name': font_family,
        'font_size': 10,
        'bold': True,
        'font_color': '#1E293B',
        'align': 'left'
    })

    sig_line_format = workbook.add_format({
        'font_name': font_family,
        'font_size': 10,
        'align': 'left'
    })

    # Sheet 1: Report Data
    ws1 = workbook.add_worksheet('Report Data')
    ws1.set_zoom(100)
    ws1.hide_gridlines(2) # Show gridlines explicitly on data

    # 1. School Logo
    logo_path = os.path.join(os.path.dirname(__file__), '..', 'images', 'school_logo.png')
    if os.path.exists(logo_path):
        # Insert logo image in row 2, col 1 (A2) scaled down appropriately
        # Assuming logo is approx 512-1024px. Adjust scale to fit inside ~70px height/width.
        ws1.insert_image('A2', logo_path, {
            'x_offset': 5,
            'y_offset': 5,
            'x_scale': 0.08,
            'y_scale': 0.08,
            'positioning': 1 # Move but don't size with cells
        })
    
    # Adjust heights for header rows
    ws1.set_row(0, 10)  # Row 1 padding
    ws1.set_row(1, 24)  # Row 2 (Logo / System Name Title)
    ws1.set_row(2, 18)  # Row 3 (Subtitle)
    ws1.set_row(3, 16)  # Row 4 (Metadata)
    ws1.set_row(4, 15)  # Row 5 spacer

    # 2. Write Header Title next to logo (Column B)
    # Merging is avoided to prevent Excel layout issues
    ws1.write('B2', 'SIS Portal - Student Information System', title_format)
    ws1.write('B3', title, subtitle_format)
    current_time = datetime.now().strftime("%Y-%m-%d %I:%M %p")
    ws1.write('B4', f"Report Generated: {current_time} | Status: Official", meta_format)

    # 3. Write Table
    start_row = 5
    if len(data) > 0:
        # Get columns from keys of first dict
        columns = list(data[0].keys())
        
        # Write headers
        ws1.set_row(start_row, 26) # Taller header row
        for col_idx, col_name in enumerate(columns):
            ws1.write(start_row, col_idx, col_name, header_format)
            
        # Write data rows
        current_row = start_row + 1
        for row_idx, record in enumerate(data):
            ws1.set_row(current_row, 20) # Comfortable row height
            is_odd = (row_idx % 2 == 1)
            
            for col_idx, col_name in enumerate(columns):
                val = record[col_name]
                
                # Format mappings
                if col_name == 'Amount' or (isinstance(val, (int, float)) and col_name in ['Amount Paid', 'Tuition', 'Fee']):
                    cell_fmt = cell_currency_odd if is_odd else cell_currency_even
                    ws1.write_number(current_row, col_idx, float(val) if val is not None else 0.0, cell_fmt)
                elif col_name in ['Enrollment ID', 'Borrow ID', 'Payment ID', 'ID', 'Reference Number']:
                    cell_fmt = cell_center_odd if is_odd else cell_center_even
                    if val is not None:
                        if str(val).isdigit():
                            ws1.write_number(current_row, col_idx, int(val), cell_fmt)
                        else:
                            ws1.write(current_row, col_idx, str(val), cell_fmt)
                    else:
                        ws1.write(current_row, col_idx, '-', cell_fmt)
                else:
                    cell_fmt = cell_left_odd if is_odd else cell_left_even
                    ws1.write(current_row, col_idx, str(val) if val is not None else '-', cell_fmt)
            current_row += 1
            
        # Auto-adjust column widths based on table content
        for col_idx, col_name in enumerate(columns):
            max_len = len(str(col_name))
            for record in data:
                val = record[col_name]
                if val is not None:
                    # Formatting strings might add length, adjust slightly
                    val_str = str(val)
                    if col_name == 'Amount':
                        val_str = f"₱{float(val):,.2f}"
                    max_len = max(max_len, len(val_str))
            # Set minimum width to avoid cropping
            col_width = max(max_len + 3, 12)
            # Make columns A and B wide enough for logo and title
            if col_idx == 0:
                col_width = max(col_width, 14)
            elif col_idx == 1:
                col_width = max(col_width, 22)
            ws1.set_column(col_idx, col_idx, col_width)
            
        # 4. Signature Block (Below data table, aligned to the right-ish column)
        sig_start_row = current_row + 2
        sig_col = max(0, len(columns) - 3) # Place in last columns
        
        ws1.write(sig_start_row, sig_col, "Generated and Certified by:", sig_label_format)
        ws1.write(sig_start_row + 2, sig_col, "___________________________________", sig_line_format)
        ws1.write(sig_start_row + 3, sig_col, user_name, sig_label_format)
        ws1.write(sig_start_row + 4, sig_col, f"{user_role}, SIS Department", sig_line_format)
        ws1.write(sig_start_row + 5, sig_col, f"Date: {datetime.now().strftime('%Y-%m-%d')}", sig_line_format)
    else:
        # Empty report
        ws1.write(start_row, 0, "No records found.", cell_left_even)
        ws1.set_column(0, 0, 24)

    # Sheet 2: Data Visualization
    ws2 = workbook.add_worksheet('Data Charts')
    ws2.hide_gridlines(2)
    
    # Summarize data for Sheet 2 charts
    if len(data) > 0:
        summary_title_format = workbook.add_format({
            'font_name': font_family,
            'font_size': 12,
            'bold': True,
            'font_color': '#1E3A8A'
        })
        summary_header_format = workbook.add_format({
            'font_name': font_family,
            'font_size': 10,
            'bold': True,
            'font_color': '#FFFFFF',
            'bg_color': '#475569', # Slate Gray
            'align': 'left',
            'border': 1
        })
        summary_cell_left = workbook.add_format({
            'font_name': font_family,
            'font_size': 10,
            'align': 'left',
            'border': 1,
            'border_color': '#CBD5E1'
        })
        summary_cell_right = workbook.add_format({
            'font_name': font_family,
            'font_size': 10,
            'align': 'right',
            'border': 1,
            'border_color': '#CBD5E1'
        })
        summary_currency_right = workbook.add_format({
            'font_name': font_family,
            'font_size': 10,
            'align': 'right',
            'border': 1,
            'border_color': '#CBD5E1',
            'num_format': '₱#,##0.00'
        })

        if report_type == 'enrollments':
            # Group by "Department"
            groups = {}
            for row in data:
                dept = row.get('Department', 'Unassigned')
                groups[dept] = groups.get(dept, 0) + 1
            
            # Write summary table on Sheet 2
            ws2.write('A1', 'Enrollment Statistics by Department', summary_title_format)
            ws2.write('A3', 'Department', summary_header_format)
            ws2.write('B3', 'Student Count', summary_header_format)
            
            row_idx = 3
            for dept, count in groups.items():
                ws2.write(row_idx, 0, dept, summary_cell_left)
                ws2.write_number(row_idx, 1, count, summary_cell_right)
                row_idx += 1
                
            # Create Column Chart
            chart = workbook.add_chart({'type': 'column'})
            chart.add_series({
                'name': "='Data Charts'!$B$3",
                'categories': f"='Data Charts'!$A$4:$A${row_idx}",
                'values': f"='Data Charts'!$B$4:$B${row_idx}",
                'fill': {'color': '#3B82F6'}, # Blue
                'border': {'color': '#1D4ED8'}
            })
            chart.set_title({'name': 'Enrollment Distribution per Department', 'name_font': {'name': font_family, 'size': 12, 'bold': True}})
            chart.set_x_axis({'name': 'Departments', 'name_font': {'name': font_family, 'size': 10}})
            chart.set_y_axis({'name': 'Number of Students', 'name_font': {'name': font_family, 'size': 10}})
            chart.set_legend({'position': 'none'})
            
            # Position Chart
            ws2.insert_chart('D2', chart, {'x_scale': 1.3, 'y_scale': 1.3})
            ws2.set_column(0, 0, 24)
            ws2.set_column(1, 1, 14)

        elif report_type == 'borrowings':
            # Group by "Book Category"
            groups = {}
            for row in data:
                cat = row.get('Book Category', 'General')
                groups[cat] = groups.get(cat, 0) + 1
                
            # Write summary table on Sheet 2
            ws2.write('A1', 'Book Borrowings by Category', summary_title_format)
            ws2.write('A3', 'Book Category', summary_header_format)
            ws2.write('B3', 'Borrowings Count', summary_header_format)
            
            row_idx = 3
            for cat, count in groups.items():
                ws2.write(row_idx, 0, cat, summary_cell_left)
                ws2.write_number(row_idx, 1, count, summary_cell_right)
                row_idx += 1
                
            # Create Pie/Doughnut Chart
            chart = workbook.add_chart({'type': 'doughnut'})
            chart.add_series({
                'name': 'Borrowings Category Share',
                'categories': f"='Data Charts'!$A$4:$A${row_idx}",
                'values': f"='Data Charts'!$B$4:$B${row_idx}",
                'points': [
                    {'fill': {'color': '#3B82F6'}}, # Blue
                    {'fill': {'color': '#10B981'}}, # Green
                    {'fill': {'color': '#F59E0B'}}, # Amber
                    {'fill': {'color': '#EF4444'}}, # Red
                    {'fill': {'color': '#8B5CF6'}}, # Purple
                    {'fill': {'color': '#EC4899'}}, # Pink
                ]
            })
            chart.set_title({'name': 'Library Loans share by Category', 'name_font': {'name': font_family, 'size': 12, 'bold': True}})
            chart.set_style(10) # Premium standard style
            
            # Position Chart
            ws2.insert_chart('D2', chart, {'x_scale': 1.3, 'y_scale': 1.3})
            ws2.set_column(0, 0, 24)
            ws2.set_column(1, 1, 16)

        elif report_type == 'payments':
            # Group by "Payment Method"
            groups = {}
            for row in data:
                method = row.get('Payment Method', 'Other')
                amt = float(row.get('Amount', 0.0))
                groups[method] = groups.get(method, 0.0) + amt
                
            # Write summary table on Sheet 2
            ws2.write('A1', 'Total Payments by Method', summary_title_format)
            ws2.write('A3', 'Payment Method', summary_header_format)
            ws2.write('B3', 'Total Amount', summary_header_format)
            
            row_idx = 3
            for method, total in groups.items():
                ws2.write(row_idx, 0, method, summary_cell_left)
                ws2.write_number(row_idx, 1, total, summary_currency_right)
                row_idx += 1
                
            # Create Column Chart
            chart = workbook.add_chart({'type': 'column'})
            chart.add_series({
                'name': "='Data Charts'!$B$3",
                'categories': f"='Data Charts'!$A$4:$A${row_idx}",
                'values': f"='Data Charts'!$B$4:$B${row_idx}",
                'fill': {'color': '#10B981'}, # Green
                'border': {'color': '#047857'}
            })
            chart.set_title({'name': 'Payment Totals by Transaction Channel', 'name_font': {'name': font_family, 'size': 12, 'bold': True}})
            chart.set_x_axis({'name': 'Payment Channel', 'name_font': {'name': font_family, 'size': 10}})
            chart.set_y_axis({'name': 'Amount Paid (PHP)', 'name_font': {'name': font_family, 'size': 10}, 'num_format': '₱#,##0'})
            chart.set_legend({'position': 'none'})
            
            # Position Chart
            ws2.insert_chart('D2', chart, {'x_scale': 1.3, 'y_scale': 1.3})
            ws2.set_column(0, 0, 24)
            ws2.set_column(1, 1, 18)
    else:
        ws2.write('A1', 'No records available to chart.', summary_title_format)

    # Close workbook
    workbook.close()
    print("Success: Excel file generated.")

if __name__ == "__main__":
    main()
