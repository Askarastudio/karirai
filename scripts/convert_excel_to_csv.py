#!/usr/bin/env python3
"""
Convert Excel files to CSV for KARIRAI data import
Usage: python scripts/convert_excel_to_csv.py
"""

import pandas as pd
import os

def convert_excel_to_csv(excel_file, csv_file):
    """Convert Excel file to CSV"""
    try:
        if not os.path.exists(excel_file):
            print(f"❌ File not found: {excel_file}")
            return False
            
        # Read Excel file
        df = pd.read_excel(excel_file)
        
        # Clean column names (remove spaces, strip)
        df.columns = df.columns.str.strip()
        
        # Save to CSV
        df.to_csv(csv_file, index=False, encoding='utf-8')
        
        print(f"✅ Converted {excel_file} to {csv_file}")
        print(f"   Rows: {len(df)}, Columns: {len(df.columns)}")
        print(f"   Columns: {', '.join(df.columns)}")
        
        return True
    except Exception as e:
        print(f"❌ Error converting {excel_file}: {e}")
        return False

if __name__ == "__main__":
    print("=== KARIRAI Excel to CSV Converter ===\n")
    
    # Convert skills
    print("1. Converting skills_master_200plus.xlsx...")
    success1 = convert_excel_to_csv(
        'datasets/skills_master_200plus.xlsx',
        'datasets/skills_master.csv'
    )
    
    print("\n2. Converting job_list.xlsx...")
    success2 = convert_excel_to_csv(
        'datasets/job_list.xlsx',
        'datasets/jobs_master.csv'
    )
    
    print("\n" + "="*50)
    if success1 and success2:
        print("✅ All files converted successfully!")
        print("\nNext step: Run import script")
        print("  cd apps/api")
        print("  php import_master_data.php")
    else:
        print("⚠️  Some files failed to convert")
