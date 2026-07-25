#!/usr/bin/env python3
"""
File Organizer Script
Organizes files in a directory by creating subdirectories based on file extensions.
"""

import os
import shutil
from pathlib import Path
from datetime import datetime


def organize_files(directory_path: str, dry_run: bool = False) -> dict:
    """
    Organize files in the given directory by moving them into 
    subdirectories named after their extensions.
    
    Args:
        directory_path: Path to the directory to organize
        dry_run: If True, only show what would be done without making changes
    
    Returns:
        Dictionary with statistics about the organization
    """
    stats = {
        'organized': 0,
        'skipped': 0,
        'errors': 0,
        'extensions': {}
    }
    
    dir_path = Path(directory_path)
    
    if not dir_path.exists():
        raise FileNotFoundError(f"Directory '{directory_path}' does not exist")
    
    if not dir_path.is_dir():
        raise NotADirectoryError(f"'{directory_path}' is not a directory")
    
    # Get all files in the directory (not subdirectories)
    files = [f for f in dir_path.iterdir() if f.is_file()]
    
    for file_path in files:
        # Skip hidden files and the script itself
        if file_path.name.startswith('.') or file_path.name == __file__:
            stats['skipped'] += 1
            continue
        
        # Get file extension
        extension = file_path.suffix.lower().lstrip('.') or 'no_extension'
        
        # Create target directory
        target_dir = dir_path / extension
        target_path = target_dir / file_path.name
        
        # Handle duplicate filenames
        if target_path.exists():
            timestamp = datetime.now().strftime('%Y%m%d_%H%M%S')
            new_name = f"{file_path.stem}_{timestamp}{file_path.suffix}"
            target_path = target_dir / new_name
        
        if dry_run:
            print(f"[DRY RUN] Would move: {file_path.name} -> {extension}/{target_path.name}")
            stats['organized'] += 1
            stats['extensions'][extension] = stats['extensions'].get(extension, 0) + 1
        else:
            try:
                # Create extension directory if it doesn't exist
                target_dir.mkdir(exist_ok=True)
                
                # Move the file
                shutil.move(str(file_path), str(target_path))
                
                print(f"Moved: {file_path.name} -> {extension}/")
                stats['organized'] += 1
                stats['extensions'][extension] = stats['extensions'].get(extension, 0) + 1
                
            except Exception as e:
                print(f"Error moving {file_path.name}: {e}")
                stats['errors'] += 1
    
    return stats


def print_summary(stats: dict):
    """Print a summary of the organization operation."""
    print("\n" + "="*50)
    print("ORGANIZATION SUMMARY")
    print("="*50)
    print(f"Files organized: {stats['organized']}")
    print(f"Files skipped: {stats['skipped']}")
    print(f"Errors: {stats['errors']}")
    
    if stats['extensions']:
        print("\nFiles by extension:")
        for ext, count in sorted(stats['extensions'].items()):
            print(f"  .{ext}: {count} file(s)")
    
    print("="*50)


def main():
    """Main entry point for the file organizer."""
    import argparse
    
    parser = argparse.ArgumentParser(
        description='Organize files in a directory by their extensions'
    )
    parser.add_argument(
        'directory',
        nargs='?',
        default='.',
        help='Directory to organize (default: current directory)'
    )
    parser.add_argument(
        '--dry-run',
        action='store_true',
        help='Show what would be done without making changes'
    )
    
    args = parser.parse_args()
    
    print(f"Organizing files in: {os.path.abspath(args.directory)}")
    if args.dry_run:
        print("(Dry run mode - no changes will be made)\n")
    else:
        print()
    
    try:
        stats = organize_files(args.directory, dry_run=args.dry_run)
        print_summary(stats)
    except (FileNotFoundError, NotADirectoryError) as e:
        print(f"Error: {e}")
        return 1
    
    return 0


if __name__ == '__main__':
    exit(main())
